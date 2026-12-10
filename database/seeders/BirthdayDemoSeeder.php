<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Gives the demo accounts birthdays and join dates so the dashboard widget
 * has something to show. Only fills birthdays that are still empty.
 */
class BirthdayDemoSeeder extends Seeder
{
    public function run(): void
    {
        $md = fn (int $plusDays) => now()->addDays($plusDays)->format('m-d');

        // email => [birthday (or null), joined this many days ago (or null = leave as is)]
        $plan = [
            'admin@teamboard.test' => [null, 400],
            'alice@teamboard.test' => ['1995-' . $md(0), 400],
            'brice@teamboard.test' => ['1992-' . $md(5), null],
            'carine@teamboard.test' => ['1990-' . $md(20), 120],
        ];

        foreach ($plan as $email => [$birthday, $joinedDaysAgo]) {
            $user = User::where('email', $email)->first();
            if (! $user) {
                continue;
            }

            if ($birthday && ! $user->birthday) {
                $user->birthday = $birthday;
            }
            if ($joinedDaysAgo !== null && $user->created_at->gt(now()->subDays(30))) {
                $user->created_at = now()->subDays($joinedDaysAgo);
            }
            $user->save();
        }
    }
}
