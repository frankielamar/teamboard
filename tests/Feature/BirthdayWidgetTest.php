<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BirthdayWidgetTest extends TestCase
{
    use RefreshDatabase;

    /** A staff member who joined long ago unless told otherwise. */
    private function person(string $name, ?int $birthdayInDays = null, int $joinedDaysAgo = 400, array $extra = []): User
    {
        return User::factory()->create(array_merge([
            'name' => $name,
            'birthday' => $birthdayInDays === null ? null : '1990-' . now()->addDays($birthdayInDays)->format('m-d'),
            'created_at' => now()->subDays($joinedDaysAgo),
        ], $extra));
    }

    public function test_birthday_today_is_shown_on_dashboard(): void
    {
        $viewer = $this->person('Viewer Person');
        $this->person('Zed Birthdayperson', 0);

        $this->actingAs($viewer)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Zed Birthdayperson')
            ->assertSee('Today');
    }

    public function test_birthday_in_ten_days_is_shown_but_far_one_is_not(): void
    {
        $viewer = $this->person('Viewer Person');
        $this->person('Near Birthdayperson', 10);
        $this->person('Faraway Birthdayperson', 45);

        $this->actingAs($viewer)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Near Birthdayperson')
            ->assertDontSee('Faraway Birthdayperson');
    }

    public function test_empty_states_are_friendly(): void
    {
        $viewer = $this->person('Viewer Person');

        $this->actingAs($viewer)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('No birthdays in the next 30 days.')
            ->assertSee('No new joiners in the last 30 days.');
    }

    public function test_recent_joiner_is_listed_but_old_one_is_not(): void
    {
        $viewer = $this->person('Viewer Person');
        $this->person('Fresh Joinerperson', null, 3);
        $this->person('Veteran Workerperson', null, 90);

        $this->actingAs($viewer)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Fresh Joinerperson')
            ->assertDontSee('Veteran Workerperson');
    }

    public function test_upcoming_birthdays_are_sorted_nearest_first_and_wrap_the_year(): void
    {
        $this->person('Later One', 25);
        $this->person('Sooner One', 3);
        $this->person('No Birthday One');

        $rows = User::upcomingBirthdays(30);

        $this->assertSame(['Sooner One', 'Later One'], $rows->map(fn ($r) => $r['user']->name)->all());
        $this->assertSame(3, $rows[0]['days']);
        $this->assertSame(25, $rows[1]['days']);
    }

    public function test_user_can_save_birthday_on_profile(): void
    {
        $user = $this->person('Profile Person');

        $this->actingAs($user)
            ->put('/profile', ['name' => 'Profile Person', 'birthday' => '1995-04-12'])
            ->assertRedirect('/profile');

        $this->assertSame('1995-04-12', $user->fresh()->birthday->toDateString());
    }

    public function test_future_birthday_is_rejected(): void
    {
        $user = $this->person('Profile Person');

        $this->actingAs($user)
            ->put('/profile', ['name' => 'Profile Person', 'birthday' => now()->addDay()->toDateString()])
            ->assertSessionHasErrors('birthday');
    }

    public function test_admin_can_set_birthday_when_adding_staff(): void
    {
        $admin = $this->person('Admin Person', null, 400, ['role' => 'admin']);

        $this->actingAs($admin)->post('/admin/staff', [
            'name' => 'New Hire',
            'email' => 'newhire@example.com',
            'password' => 'password123',
            'role' => 'staff',
            'birthday' => '1998-07-21',
        ])->assertRedirect();

        $hire = User::where('email', 'newhire@example.com')->first();
        $this->assertNotNull($hire);
        $this->assertSame('1998-07-21', $hire->birthday->toDateString());
    }
}
