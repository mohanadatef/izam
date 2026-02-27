<?php

namespace Modules\Inventory\Tests\Feature;

use Tests\TestCase;
use Modules\Inventory\App\Models\Warehouse;
use Modules\Inventory\App\Models\InventoryItem;
use Modules\Inventory\App\Models\Stock;
use Modules\TeamManagement\App\Models\User;
use Modules\TeamManagement\App\Models\Permission;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StockTransferFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Permission::create(['name' => 'transfer stock', 'guard_name' => 'web']);
        Permission::create(['name' => 'view inventory', 'guard_name' => 'web']);
    }

    public function test_successful_stock_transfer()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('transfer stock');
        Sanctum::actingAs($user);

        $warehouseA = Warehouse::create(['name' => 'A', 'location' => 'Loc A']);
        $warehouseB = Warehouse::create(['name' => 'B', 'location' => 'Loc B']);
        $item = InventoryItem::create(['name' => 'Item 1', 'sku' => 'ITM1', 'price' => 100]);
        
        Stock::create([
            'warehouse_id' => $warehouseA->id,
            'inventory_item_id' => $item->id,
            'quantity' => 100,
        ]);

        $response = $this->postJson('/api/v1/stock-transfers', [
            'inventory_item_id' => $item->id,
            'from_warehouse_id' => $warehouseA->id,
            'to_warehouse_id' => $warehouseB->id,
            'quantity' => 40,
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('status', 'Success');
    }

    public function test_unauthorized_user_cannot_transfer_stock()
    {
        $user = User::factory()->create(); // No permissions
        Sanctum::actingAs($user);

        $warehouseA = Warehouse::create(['name' => 'A', 'location' => 'Loc A']);
        $warehouseB = Warehouse::create(['name' => 'B', 'location' => 'Loc B']);
        $item = InventoryItem::create(['name' => 'Item 1', 'sku' => 'ITM1', 'price' => 100]);

        $response = $this->postJson('/api/v1/stock-transfers', [
            'inventory_item_id' => $item->id,
            'from_warehouse_id' => $warehouseA->id,
            'to_warehouse_id' => $warehouseB->id,
            'quantity' => 10,
        ]);

        $response->assertStatus(403);
    }
}
