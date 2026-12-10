<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_create_staff_member(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/staff', [
                'name' => 'New Worker',
                'email' => 'worker@teamboard.test',
                'password' => 'password123',
                'department' => 'Operations',
                'position' => 'Coordinator',
                'phone' => '670000099',
                'role' => 'staff',
            ])
            ->assertRedirect('/admin/staff');

        $this->assertDatabaseHas('users', [
            'email' => 'worker@teamboard.test',
            'department' => 'Operations',
            'role' => 'staff',
        ]);
    }

    public function test_admin_can_create_admin_account(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/staff', [
                'name' => 'New Admin',
                'email' => 'new-admin@teamboard.test',
                'password' => 'password123',
                'department' => 'Administration',
                'position' => 'Manager',
                'phone' => '670000098',
                'role' => 'admin',
            ])
            ->assertRedirect('/admin/staff');

        $this->assertDatabaseHas('users', [
            'email' => 'new-admin@teamboard.test',
            'role' => 'admin',
        ]);
    }

    public function test_staff_cannot_create_users(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)
            ->get('/admin/staff/create')
            ->assertForbidden();
    }

    public function test_admin_directory_link_is_visible_only_to_admins(): void
    {
        $admin = $this->admin();
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($admin)
            ->get('/staff')
            ->assertOk()
            ->assertSee('Add new staff');

        $this->actingAs($staff)
            ->get('/staff')
            ->assertOk()
            ->assertDontSee('Add new staff');
    }
}
