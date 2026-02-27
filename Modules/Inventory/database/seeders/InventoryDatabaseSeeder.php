<?php

namespace Modules\Inventory\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\TeamManagement\App\Models\User;
use Modules\Inventory\App\Models\Warehouse;
use Modules\Inventory\App\Models\InventoryItem;
use Modules\Inventory\App\Models\Stock;
use Illuminate\Support\Facades\Hash;

class InventoryDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create a test user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        // Create Warehouses
        $main = Warehouse::firstOrCreate(['name' => 'Main Warehouse'], ['location' => 'New York']);
        $secondary = Warehouse::firstOrCreate(['name' => 'Secondary Warehouse'], ['location' => 'Los Angeles']);

        // Create Items
        $iphone = InventoryItem::firstOrCreate(
            ['sku' => 'IPHONE-15'],
            ['name' => 'iPhone 15', 'price' => 999.99, 'description' => 'Latest Apple flagship']
        );

        $macbook = InventoryItem::firstOrCreate(
            ['sku' => 'MBP-14'],
            ['name' => 'MacBook Pro 14', 'price' => 1999.99, 'description' => 'M3 chip powerhouse']
        );

        // Seed stock
        Stock::updateOrCreate(
            ['warehouse_id' => $main->id, 'inventory_item_id' => $iphone->id],
            ['quantity' => 100]
        );

        Stock::updateOrCreate(
            ['warehouse_id' => $main->id, 'inventory_item_id' => $macbook->id],
            ['quantity' => 50]
        );

        Stock::updateOrCreate(
            ['warehouse_id' => $secondary->id, 'inventory_item_id' => $iphone->id],
            ['quantity' => 20]
        );
    }
}
