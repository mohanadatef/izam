<?php

namespace Modules\Inventory\App\UseCases;

use Modules\Inventory\App\Models\InventoryItem;
use Illuminate\Pagination\LengthAwarePaginator;

class SearchInventoryItemsUseCase
{
    public function execute(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return InventoryItem::query()
            ->searchByName($filters['name'] ?? null)
            ->priceRange(
                $filters['min_price'] ?? null,
                $filters['max_price'] ?? null
            )
            ->paginate($perPage);
    }
}
