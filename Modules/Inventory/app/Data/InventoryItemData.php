<?php

namespace Modules\Inventory\App\Data;

use Spatie\LaravelData\Data;
use Illuminate\Validation\Rule;
use Spatie\LaravelData\Support\Validation\ValidationContext;

class InventoryItemData extends Data
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $sku,
        public float $price,
        public ?string $description = null,
    ) {}

    public static function rules(ValidationContext $context): array
    {
        $id = $context->payload['id'] ?? null;
        
        return [
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', Rule::unique('inventory_items', 'sku')->ignore($id)],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ];
    }
}
