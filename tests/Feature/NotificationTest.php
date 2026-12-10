<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_bell_shows_unread_announcements(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create();
        $admin->announcements()->create(['title' => 'Fresh news', 'body' => 'Body']);

        $this->actingAs($staff)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Notifications')
            ->assertSee('Fresh news');
    }

    public function test_mark_all_read_records_every_unread_announcement(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create();
        $admin->announcements()->create(['title' => 'One', 'body' => 'Body']);
        $admin->announcements()->create(['title' => 'Two', 'body' => 'Body']);

        $this->actingAs($staff)->post('/notifications/read-all')->assertRedirect();

        $this->assertDatabaseCount('announcement_reads', 2);
    }

    public function test_guest_cannot_mark_all_read(): void
    {
        $this->post('/notifications/read-all')->assertRedirect('/login');
    }
}
