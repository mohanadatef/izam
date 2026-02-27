<?php

namespace Modules\Inventory\App\Data;

use Spatie\LaravelData\Data;

class StockAdjustmentData extends Data
{
    public function __construct(
        public int $warehouse_id,
        public int $inventory_item_id,
        public int $quantity,
        public string $type, // 'add' or 'settle' (set absolute)
    ) {}

    public static function rules(): array
    {
        return [
            'warehouse_id' => ['required', 'exists:warehouses,id'],
            'inventory_item_id' => ['required', 'exists:inventory_items,id'],
            'quantity' => ['required', 'integer', 'min:0'],
            'type' => ['required', 'in:add,settle'],
        ];
    }
}
