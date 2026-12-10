<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduledAnnouncementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function staff(): User
    {
        return User::factory()->create(['role' => 'staff']);
    }

    private function makePost(User $author, string $title, array $dates = []): Announcement
    {
        return Announcement::create(array_merge([
            'user_id' => $author->id,
            'title' => $title,
            'body' => 'Body text',
            'category' => 'General',
            'pinned' => false,
        ], $dates));
    }

    public function test_announcement_without_dates_is_visible_to_staff(): void
    {
        $this->makePost($this->admin(), 'Always on');

        $this->actingAs($this->staff())->get(route('announcements.index'))
            ->assertOk()->assertSee('Always on');
    }

    public function test_published_announcement_is_visible_to_staff(): void
    {
        $this->makePost($this->admin(), 'Live now', ['publish_at' => now()->subHour()]);

        $this->actingAs($this->staff())->get(route('announcements.index'))
            ->assertOk()->assertSee('Live now');
    }

    public function test_scheduled_announcement_is_hidden_from_staff(): void
    {
        $this->makePost($this->admin(), 'Coming tomorrow', ['publish_at' => now()->addDay()]);

        $this->actingAs($this->staff())->get(route('announcements.index'))
            ->assertOk()->assertDontSee('Coming tomorrow');
    }

    public function test_expired_announcement_is_hidden_from_staff(): void
    {
        $this->makePost($this->admin(), 'Old news', ['expires_at' => now()->subMinute()]);

        $this->actingAs($this->staff())->get(route('announcements.index'))
            ->assertOk()->assertDontSee('Old news');
    }

    public function test_staff_cannot_open_a_scheduled_announcement_by_link(): void
    {
        $post = $this->makePost($this->admin(), 'Secret plan', ['publish_at' => now()->addDay()]);

        $this->actingAs($this->staff())->get(route('announcements.show', $post))
            ->assertNotFound();
    }

    public function test_admin_sees_scheduled_and_expired_with_labels(): void
    {
        $admin = $this->admin();
        $this->makePost($admin, 'Future item', ['publish_at' => now()->addDay()]);
        $this->makePost($admin, 'Past item', ['expires_at' => now()->subDay()]);

        $this->actingAs($admin)->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Future item')
            ->assertSee('Past item')
            ->assertSee('Scheduled')
            ->assertSee('Expired');
    }

    public function test_admin_can_create_a_scheduled_announcement(): void
    {
        $this->actingAs($this->admin())->post(route('announcements.store'), [
            'title' => 'Planned post',
            'body' => 'Details',
            'category' => 'General',
            'publish_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'expires_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('announcements.index'));

        $this->assertDatabaseHas('announcements', ['title' => 'Planned post']);
    }

    public function test_expiry_must_be_after_publish_date(): void
    {
        $this->actingAs($this->admin())->post(route('announcements.store'), [
            'title' => 'Bad dates',
            'body' => 'Details',
            'category' => 'General',
            'publish_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'expires_at' => now()->addDay()->format('Y-m-d\TH:i'),
        ])->assertSessionHasErrors('expires_at');

        $this->assertDatabaseMissing('announcements', ['title' => 'Bad dates']);
    }
}
