<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_search(): void
    {
        $this->getJson('/search?q=anything')->assertUnauthorized();
    }

    public function test_short_query_returns_nothing(): void
    {
        $this->actingAs(User::factory()->create())
            ->getJson('/search?q=a')
            ->assertOk()
            ->assertExactJson(['staff' => [], 'announcements' => [], 'documents' => []]);
    }

    public function test_finds_staff_by_name(): void
    {
        User::factory()->create(['name' => 'Zed Quincy', 'department' => 'IT']);

        $this->actingAs(User::factory()->create())
            ->getJson('/search?q=Quincy')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Zed Quincy']);
    }

    public function test_finds_announcement_by_title(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->announcements()->create(['title' => 'Quarterly review', 'body' => 'Body']);

        $this->actingAs(User::factory()->create())
            ->getJson('/search?q=Quarterly')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Quarterly review']);
    }
}
