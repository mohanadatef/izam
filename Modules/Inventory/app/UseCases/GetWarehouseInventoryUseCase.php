<?php

namespace Modules\Inventory\App\UseCases;

use Illuminate\Support\Facades\Cache;
use Modules\Inventory\App\Models\Warehouse;
use Illuminate\Database\Eloquent\Collection;

class GetWarehouseInventoryUseCase
{
    public function execute(int $warehouseId): array
    {
        $cacheKey = "warehouse_{$warehouseId}_inventory";

        // We're caching this for an hour, but we invalidate it manually 
        // whenever a stock transfer or adjustment happens.
        return Cache::remember($cacheKey, 3600, function () use ($warehouseId) {
            $warehouse = Warehouse::with('inventoryItems')->findOrFail($warehouseId);
            
            // Map the eloquent collection into a clean array for the API response.
            // Getting quantity from the pivot table 'stocks'.
            return $warehouse->inventoryItems->map(fn($item) => [
                'id' => $item->id,
                'name' => $item->name,
                'sku' => $item->sku,
                'quantity' => $item->pivot->quantity,
                'price' => $item->price,
            ])->toArray();
        });
    }
}
