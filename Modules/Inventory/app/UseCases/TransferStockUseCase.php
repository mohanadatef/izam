<?php

namespace Modules\Inventory\App\UseCases;

use Illuminate\Support\Facades\DB;
use Modules\Inventory\App\Models\Stock;
use Modules\Inventory\App\Models\StockTransfer;
use Modules\Inventory\App\Data\StockTransferData;
use Modules\Inventory\App\Events\LowStockDetected;
use Exception;

class TransferStockUseCase
{
    public function execute(StockTransferData $data): StockTransfer
    {
        // Using a transaction is a must here. We can't afford partially updated stock levels.
        return DB::transaction(function () use ($data) {
            
            // We lock the row for update to prevent other transfers from messing with the quantity
            // while we are calculating the new balance. 
            $sourceStock = Stock::where('warehouse_id', $data->from_warehouse_id)
                ->where('inventory_item_id', $data->inventory_item_id)
                ->lockForUpdate()
                ->first();

            // Quick check if they actually have the goods
            if (!$sourceStock || $sourceStock->quantity < $data->quantity) {
                throw new Exception("Insufficient stock in source warehouse.");
            }

            // Take out the items from source
            $sourceStock->decrement('quantity', $data->quantity);

            // Add to destination
            $destinationStock = Stock::firstOrCreate(
                [
                    'warehouse_id' => $data->to_warehouse_id,
                    'inventory_item_id' => $data->inventory_item_id,
                ],
                ['quantity' => 0]
            );
            $destinationStock->increment('quantity', $data->quantity);

            // Log transfer
            $transfer = StockTransfer::create([
                'inventory_item_id' => $data->inventory_item_id,
                'from_warehouse_id' => $data->from_warehouse_id,
                'to_warehouse_id' => $data->to_warehouse_id,
                'quantity' => $data->quantity,
                'status' => 'completed',
            ]);

            // Check for low stock (e.g., threshold is 10)
            if ($sourceStock->fresh()->quantity < 10) {
                event(new LowStockDetected($sourceStock));
            }

            // We need to clear the cache for both the source and target warehouses
            // otherwise users will see old quantities until the cache expires.
            \Illuminate\Support\Facades\Cache::forget("warehouse_{$data->from_warehouse_id}_inventory");
            \Illuminate\Support\Facades\Cache::forget("warehouse_{$data->to_warehouse_id}_inventory");

            return $transfer;
        });
    }
}
