<?php

namespace Modules\Inventory\Tests\Unit;

use Tests\TestCase;
use Modules\Inventory\App\Models\Warehouse;
use Modules\Inventory\App\Models\InventoryItem;
use Modules\Inventory\App\Models\Stock;
use Modules\Inventory\App\UseCases\TransferStockUseCase;
use Modules\Inventory\App\Data\StockTransferData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Exception;

class StockTransferUnitTest extends TestCase
{
    use RefreshDatabase;

    protected TransferStockUseCase $useCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useCase = new TransferStockUseCase();
    }

    public function test_cannot_transfer_more_than_available_quantity()
    {
        $warehouseA = Warehouse::create(['name' => 'A']);
        $warehouseB = Warehouse::create(['name' => 'B']);
        $item = InventoryItem::create(['name' => 'Item 1', 'sku' => 'ITM1', 'price' => 100]);
        
        Stock::create([
            'warehouse_id' => $warehouseA->id,
            'inventory_item_id' => $item->id,
            'quantity' => 5,
        ]);

        $data = new StockTransferData(
            inventory_item_id: $item->id,
            from_warehouse_id: $warehouseA->id,
            to_warehouse_id: $warehouseB->id,
            quantity: 10
        );

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Insufficient stock in source warehouse.");

        $this->useCase->execute($data);
    }
}
