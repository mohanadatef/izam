<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventory\App\Http\Controllers\InventoryItemController;
use Modules\Inventory\App\Http\Controllers\WarehouseController;
use Modules\Inventory\App\Http\Controllers\StockController;
use Modules\Inventory\App\Http\Controllers\AuthController;

Route::prefix('v1')->group(function () {
    // Public/Auth routes
    Route::post('/login', [AuthController::class, 'login']);

    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {
        
        // Items Management (Full CRUD + Custom index for searching)
        Route::apiResource('items', InventoryItemController::class);
        Route::get('/inventory', [InventoryItemController::class, 'index']); 
        
        // Warehouse Management (Full CRUD + Specific warehouse inventory)
        Route::apiResource('warehouses', WarehouseController::class);
        Route::get('/warehouses/{id}/inventory', [WarehouseController::class, 'inventory']);
        
        // Stock Operations
        Route::post('/stock-transfers', [StockController::class, 'transfer']);
        Route::post('/stock-adjust', [StockController::class, 'adjust']);
    });
});
