<?php

namespace Modules\TeamManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\TeamManagement\App\Models\User;
use Modules\TeamManagement\App\Models\Role;
use Modules\TeamManagement\App\Models\Permission;
use Illuminate\Support\Facades\Hash;

class TeamManagementDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Permissions
        $permissions = [
            'manage inventory',
            'view inventory',
            'transfer stock',
            'manage team',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // 2. Create Roles and Assign Permissions
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions($permissions);

        $managerRole = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);
        $managerRole->syncPermissions(['view inventory', 'transfer stock']);

        $staffRole = Role::firstOrCreate(['name' => 'Staff', 'guard_name' => 'web']);
        $staffRole->syncPermissions(['view inventory']);

        // 3. Create Default Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@izam.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
            ]
        );

        $admin->assignRole($adminRole);

        // 4. Create a Manager
        $manager = User::firstOrCreate(
            ['email' => 'manager@izam.com'],
            [
                'name' => 'Warehouse Manager',
                'password' => Hash::make('password'),
            ]
        );

        $manager->assignRole($managerRole);
    }
}
