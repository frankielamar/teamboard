<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeEvent(User $author, string $title, $date, array $extra = []): Announcement
    {
        return Announcement::create(array_merge([
            'user_id' => $author->id,
            'title' => $title,
            'body' => 'Details',
            'category' => 'Event',
            'event_date' => $date->toDateString(),
        ], $extra));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/calendar')->assertRedirect('/login');
    }

    public function test_calendar_shows_event_in_current_month(): void
    {
        $admin = $this->admin();
        $this->makeEvent($admin, 'Quarterly review meeting', now()->startOfMonth()->addDays(14));

        $this->actingAs(User::factory()->create())
            ->get('/calendar')
            ->assertOk()
            ->assertSee('Quarterly review meeting')
            ->assertSee(now()->format('F Y'));
    }

    public function test_announcement_without_event_date_is_not_on_calendar(): void
    {
        $admin = $this->admin();
        Announcement::create([
            'user_id' => $admin->id,
            'title' => 'Plain notice without date',
            'body' => 'Nothing to see',
            'category' => 'General',
        ]);

        $this->actingAs($admin)->get('/calendar')->assertOk()->assertDontSee('Plain notice without date');
    }

    public function test_month_navigation_shows_other_months(): void
    {
        $admin = $this->admin();
        $nextMonth = now()->startOfMonth()->addMonthNoOverflow();
        $this->makeEvent($admin, 'Next month workshop', $nextMonth->copy()->addDays(14));

        $this->actingAs($admin)->get('/calendar')->assertOk()->assertDontSee('Next month workshop');

        $this->actingAs($admin)
            ->get('/calendar?month=' . $nextMonth->format('Y-m'))
            ->assertOk()
            ->assertSee('Next month workshop')
            ->assertSee($nextMonth->format('F Y'));
    }

    public function test_invalid_month_falls_back_to_current_month(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/calendar?month=banana')
            ->assertOk()
            ->assertSee(now()->format('F Y'));
    }

    public function test_staff_do_not_see_unpublished_events_but_admin_does(): void
    {
        $admin = $this->admin();
        $this->makeEvent($admin, 'Secret future event', now()->startOfMonth()->addDays(14), [
            'publish_at' => now()->addDays(3),
        ]);

        $this->actingAs(User::factory()->create())
            ->get('/calendar')
            ->assertOk()
            ->assertDontSee('Secret future event');

        $this->actingAs($admin)
            ->get('/calendar')
            ->assertOk()
            ->assertSee('Secret future event');
    }

    public function test_admin_can_save_event_date_on_announcement(): void
    {
        $date = now()->startOfMonth()->addDays(9)->toDateString();

        $this->actingAs($this->admin())
            ->post('/announcements', [
                'title' => 'Team lunch',
                'body' => 'Bring food',
                'event_date' => $date,
            ])
            ->assertRedirect('/announcements');

        $saved = Announcement::withoutGlobalScopes()->where('title', 'Team lunch')->first();
        $this->assertNotNull($saved);
        $this->assertSame($date, $saved->event_date->toDateString());
    }

    public function test_invalid_event_date_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post('/announcements', [
                'title' => 'Bad date',
                'body' => 'Oops',
                'event_date' => 'not-a-date',
            ])
            ->assertSessionHasErrors('event_date');
    }
}
