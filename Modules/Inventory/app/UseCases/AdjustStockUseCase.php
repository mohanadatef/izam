<?php

namespace Modules\Inventory\App\UseCases;

use Illuminate\Support\Facades\DB;
use Modules\Inventory\App\Models\Stock;
use Modules\Inventory\App\Data\StockAdjustmentData;
use Modules\Inventory\App\Events\LowStockDetected;

class AdjustStockUseCase
{
    public function execute(StockAdjustmentData $data): Stock
    {
        return DB::transaction(function () use ($data) {
            $stock = Stock::where('warehouse_id', $data->warehouse_id)
                ->where('inventory_item_id', $data->inventory_item_id)
                ->lockForUpdate()
                ->first();

            if ($data->type === 'add') {
                if ($stock) {
                    $stock->increment('quantity', $data->quantity);
                } else {
                    $stock = Stock::create([
                        'warehouse_id' => $data->warehouse_id,
                        'inventory_item_id' => $data->inventory_item_id,
                        'quantity' => $data->quantity,
                    ]);
                }
            } else { // settle (absolute)
                if ($stock) {
                    $stock->update(['quantity' => $data->quantity]);
                } else {
                    $stock = Stock::create([
                        'warehouse_id' => $data->warehouse_id,
                        'inventory_item_id' => $data->inventory_item_id,
                        'quantity' => $data->quantity,
                    ]);
                }
            }

            // Check low stock
            if ($stock->quantity < 10) {
                event(new LowStockDetected($stock));
            }

            // Invalidate cache
            \Illuminate\Support\Facades\Cache::forget("warehouse_{$data->warehouse_id}_inventory");

            return $stock->refresh();
        });
    }
}
