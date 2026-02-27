<?php

namespace Modules\Inventory\Tests\Feature;

use Tests\TestCase;
use Modules\Inventory\App\Models\Warehouse;
use Modules\Inventory\App\Models\InventoryItem;
use Modules\Inventory\App\Models\Stock;
use Modules\Inventory\App\Events\LowStockDetected;
use Modules\TeamManagement\App\Models\User;
use Modules\TeamManagement\App\Models\Permission;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Facades\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LowStockEventTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Permission::create(['name' => 'transfer stock', 'guard_name' => 'web']);
    }

    public function test_low_stock_event_is_fired()
    {
        Event::fake();
        $user = User::factory()->create();
        $user->givePermissionTo('transfer stock');
        Sanctum::actingAs($user);

        $warehouseA = Warehouse::create(['name' => 'A', 'location' => 'Loc A']);
        $warehouseB = Warehouse::create(['name' => 'B', 'location' => 'Loc B']);
        $item = InventoryItem::create(['name' => 'Item 1', 'sku' => 'ITM1', 'price' => 100]);
        
        Stock::create([
            'warehouse_id' => $warehouseA->id,
            'inventory_item_id' => $item->id,
            'quantity' => 15,
        ]);

        // Transfer 10, leaving 5 (below threshold of 10)
        $this->postJson('/api/v1/stock-transfers', [
            'inventory_item_id' => $item->id,
            'from_warehouse_id' => $warehouseA->id,
            'to_warehouse_id' => $warehouseB->id,
            'quantity' => 10,
        ]);

        Event::assertDispatched(LowStockDetected::class);
    }
}
