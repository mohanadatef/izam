<?php

namespace Modules\TeamManagement\Tests\Feature;

use Tests\TestCase;
use Modules\TeamManagement\App\Models\User;
use Modules\TeamManagement\App\Models\Role;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TeamManagementFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Setup initial roles for validation
        Role::create(['name' => 'Admin', 'guard_name' => 'web']);
        Role::create(['name' => 'Manager', 'guard_name' => 'web']);
    }

    public function test_can_create_team_member_with_roles()
    {
        $admin = User::factory()->create();
        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/v1/team/members', [
            'name' => 'New Staff',
            'email' => 'staff@izam.com',
            'password' => 'password123',
            'roles' => ['Manager']
        ]);

        $response->assertStatus(201);
        $response->assertJsonPath('status', 'Success');
        
        $this->assertDatabaseHas('users', [
            'email' => 'staff@izam.com',
            'name' => 'New Staff'
        ]);

        $user = User::where('email', 'staff@izam.com')->first();
        $this->assertTrue($user->hasRole('Manager'));
    }

    public function test_cannot_create_member_without_auth()
    {
        $response = $this->postJson('/api/v1/team/members', [
            'name' => 'Unauthorized',
            'email' => 'noauth@izam.com',
            'password' => 'password123'
        ]);

        $response->assertStatus(401);
    }
}
