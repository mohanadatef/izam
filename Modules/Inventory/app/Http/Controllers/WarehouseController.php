<?php

namespace Modules\Inventory\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Inventory\App\Models\Warehouse;
use Modules\Inventory\App\Data\WarehouseData;
use Modules\Inventory\App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class WarehouseController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected \Modules\Inventory\App\UseCases\GetWarehouseInventoryUseCase $getInventory
    ) {}

    public function inventory(int $id): JsonResponse
    {
        Gate::authorize('viewAny', Warehouse::class);

        $inventory = $this->getInventory->execute($id);
        
        return $this->successResponse([
            'warehouse_id' => $id,
            'inventory' => $inventory,
        ], 'Warehouse inventory retrieved successfully');
    }

    public function index(): JsonResponse
    {
        Gate::authorize('viewAny', Warehouse::class);
        
        $warehouses = Warehouse::all();
        return $this->successResponse($warehouses, 'Warehouses retrieved successfully');
    }

    public function store(WarehouseData $data): JsonResponse
    {
        Gate::authorize('create', Warehouse::class);

        $warehouse = Warehouse::create($data->toArray());
        
        return $this->successResponse(
            $warehouse,
            'Warehouse created successfully',
            201
        );
    }

    public function show(Warehouse $warehouse): JsonResponse
    {
        Gate::authorize('view', $warehouse);

        return $this->successResponse($warehouse, 'Warehouse retrieved successfully');
    }

    public function update(WarehouseData $data, Warehouse $warehouse): JsonResponse
    {
        Gate::authorize('update', $warehouse);

        $warehouse->update($data->toArray());
        
        return $this->successResponse($warehouse, 'Warehouse updated successfully');
    }

    public function destroy(Warehouse $warehouse): JsonResponse
    {
        Gate::authorize('delete', $warehouse);

        $warehouse->delete();
        
        return $this->successResponse(null, 'Warehouse deleted successfully');
    }
}
