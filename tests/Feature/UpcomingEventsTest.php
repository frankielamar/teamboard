<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpcomingEventsTest extends TestCase
{
    use RefreshDatabase;

    private function event(User $author, string $title, int $daysFromToday, array $extra = []): Announcement
    {
        return Announcement::create(array_merge([
            'user_id' => $author->id,
            'title' => $title,
            'body' => 'Details',
            'category' => 'Event',
            'event_date' => now()->addDays($daysFromToday)->toDateString(),
        ], $extra));
    }

    public function test_counter_only_counts_events_in_the_next_seven_days(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create();

        $this->event($admin, 'Today event', 0);
        $this->event($admin, 'Tomorrow event', 1);
        $this->event($admin, 'Seventh day event', 7);
        $this->event($admin, 'Past event', -1);
        $this->event($admin, 'Far event', 10);

        $this->actingAs($staff);

        $this->assertSame(3, $staff->upcomingEventsCount());
    }

    public function test_staff_do_not_count_unpublished_events_but_admin_does(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create();

        $this->event($admin, 'Hidden for now', 2, ['publish_at' => now()->addDays(3)]);

        $this->actingAs($staff);
        $this->assertSame(0, $staff->upcomingEventsCount());

        $this->actingAs($admin);
        $this->assertSame(1, $admin->upcomingEventsCount());
    }

    public function test_bell_lists_upcoming_events(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create();
        $this->event($admin, 'Safety training', 1);

        $this->actingAs($staff)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Events this week')
            ->assertSee('Safety training')
            ->assertSee('Tomorrow');
    }

    public function test_bell_hides_events_section_when_nothing_is_coming_up(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create();
        $this->event($admin, 'Distant conference', 20);

        $this->actingAs($staff)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Events this week');
    }

    public function test_calendar_page_shows_the_counter(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->event($admin, 'First', 1);
        $this->event($admin, 'Second', 2);

        $this->actingAs(User::factory()->create())
            ->get('/calendar')
            ->assertOk()
            ->assertSee('2 events in the next 7 days');
    }
}
