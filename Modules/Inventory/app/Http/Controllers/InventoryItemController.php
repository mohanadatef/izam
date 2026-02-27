<?php

namespace Modules\Inventory\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Inventory\App\Models\InventoryItem;
use Modules\Inventory\App\Data\InventoryItemData;
use Modules\Inventory\App\Traits\ApiResponse;
use Modules\Inventory\App\Transformers\InventoryItemResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class InventoryItemController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected \Modules\Inventory\App\UseCases\SearchInventoryItemsUseCase $searchItems
    ) {}

    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', InventoryItem::class);

        $items = $this->searchItems->execute($request->all());
        
        return $this->successResponse(
            InventoryItemResource::collection($items)->response()->getData(true),
            'Inventory items retrieved successfully'
        );
    }

    public function store(InventoryItemData $data): JsonResponse
    {
        Gate::authorize('create', InventoryItem::class);

        $item = InventoryItem::create($data->toArray());
        
        return $this->successResponse(
            new InventoryItemResource($item),
            'Inventory item created successfully',
            201
        );
    }

    public function show(InventoryItem $item): JsonResponse
    {
        Gate::authorize('view', $item);

        return $this->successResponse(
            new InventoryItemResource($item),
            'Inventory item retrieved successfully'
        );
    }

    public function update(InventoryItemData $data, InventoryItem $item): JsonResponse
    {
        Gate::authorize('update', $item);

        $item->update($data->toArray());
        
        return $this->successResponse(
            new InventoryItemResource($item),
            'Inventory item updated successfully'
        );
    }

    public function destroy(InventoryItem $item): JsonResponse
    {
        Gate::authorize('delete', $item);

        $item->delete();
        
        return $this->successResponse(null, 'Inventory item deleted successfully');
    }
}
