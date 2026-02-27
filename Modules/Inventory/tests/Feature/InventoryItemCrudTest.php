<?php

namespace Modules\Inventory\Tests\Feature;

use Tests\TestCase;
use Modules\Inventory\App\Models\InventoryItem;
use Modules\TeamManagement\App\Models\User;
use Modules\TeamManagement\App\Models\Permission;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class InventoryItemCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Permission::create(['name' => 'manage inventory', 'guard_name' => 'web']);
        Permission::create(['name' => 'view inventory', 'guard_name' => 'web']);
    }

    public function test_admin_can_create_item()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('manage inventory');
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/items', [
            'name' => 'Test Item',
            'sku' => 'TEST-SKU',
            'price' => 250.50,
            'description' => 'Test Description'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('inventory_items', ['sku' => 'TEST-SKU']);
    }

    public function test_staff_cannot_create_item()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view inventory'); // Only view
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/items', [
            'name' => 'Forbidden Item',
            'sku' => 'NO-PERMISSION',
            'price' => 10
        ]);

        $response->assertStatus(403);
    }

    public function test_can_soft_delete_item()
    {
        $user = User::factory()->create();
        $user->givePermissionTo('manage inventory');
        Sanctum::actingAs($user);

        $item = InventoryItem::create(['name' => 'Delete Me', 'sku' => 'DEL-1', 'price' => 5]);

        $response = $this->deleteJson("/api/v1/items/{$item->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('inventory_items', ['id' => $item->id]);
    }
}
