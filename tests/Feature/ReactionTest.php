<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReactionTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(): array
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $announcement = $admin->announcements()->create(['title' => 'Big news', 'body' => 'Body']);

        return [$admin, $announcement];
    }

    public function test_staff_can_add_and_remove_a_reaction(): void
    {
        [, $announcement] = $this->makePost();
        $staff = User::factory()->create();

        $this->actingAs($staff)->post("/announcements/{$announcement->id}/react", ['type' => 'like'])->assertRedirect();
        $this->assertDatabaseHas('announcement_reactions', ['user_id' => $staff->id, 'type' => 'like']);

        $this->actingAs($staff)->post("/announcements/{$announcement->id}/react", ['type' => 'like'])->assertRedirect();
        $this->assertDatabaseMissing('announcement_reactions', ['user_id' => $staff->id, 'type' => 'like']);
    }

    public function test_unknown_reaction_type_is_rejected(): void
    {
        [, $announcement] = $this->makePost();

        $this->actingAs(User::factory()->create())
            ->post("/announcements/{$announcement->id}/react", ['type' => 'hack'])
            ->assertSessionHasErrors('type');

        $this->assertDatabaseCount('announcement_reactions', 0);
    }

    public function test_guest_cannot_react(): void
    {
        [, $announcement] = $this->makePost();

        $this->post("/announcements/{$announcement->id}/react", ['type' => 'like'])->assertRedirect('/login');
    }

    public function test_post_page_shows_reaction_buttons(): void
    {
        [, $announcement] = $this->makePost();

        $this->actingAs(User::factory()->create())
            ->get("/announcements/{$announcement->id}")
            ->assertOk()
            ->assertSee('react-btn', false);
    }
}
