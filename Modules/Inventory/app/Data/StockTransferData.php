<?php

namespace Modules\Inventory\App\Data;

use Spatie\LaravelData\Data;

class StockTransferData extends Data
{
    public function __construct(
        public int $inventory_item_id,
        public int $from_warehouse_id,
        public int $to_warehouse_id,
        public int $quantity,
    ) {}

    public static function rules(): array
    {
        return [
            'inventory_item_id' => ['required', 'exists:inventory_items,id'],
            'from_warehouse_id' => ['required', 'exists:warehouses,id'],
            'to_warehouse_id' => ['required', 'exists:warehouses,id', 'different:from_warehouse_id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
