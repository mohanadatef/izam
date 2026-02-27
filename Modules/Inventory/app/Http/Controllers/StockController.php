<?php

namespace Modules\Inventory\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Inventory\App\UseCases\TransferStockUseCase;
use Modules\Inventory\App\UseCases\AdjustStockUseCase;
use Modules\Inventory\App\Data\StockTransferData;
use Modules\Inventory\App\Data\StockAdjustmentData;
use Modules\Inventory\App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class StockController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected TransferStockUseCase $transferUseCase,
        protected AdjustStockUseCase $adjustUseCase
    ) {}

    public function transfer(StockTransferData $data): JsonResponse
    {
        // For stock operations, we check if the user can manage inventory or has specific transfer permission
        $this->authorizeAction('transfer stock');

        try {
            $transfer = $this->transferUseCase->execute($data);
            return $this->successResponse($transfer, 'Stock transfer completed successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function adjust(StockAdjustmentData $data): JsonResponse
    {
        $this->authorizeAction('manage inventory');

        try {
            $stock = $this->adjustUseCase->execute($data);
            return $this->successResponse($stock, 'Stock adjustment successful');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    private function authorizeAction(string $permission)
    {
        if (!auth()->user()->hasPermissionTo($permission)) {
            abort(403, 'This action is unauthorized.');
        }
    }
}
