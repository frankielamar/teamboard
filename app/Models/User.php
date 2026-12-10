<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'department', 'position', 'phone', 'birthday'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birthday' => 'date:Y-m-d',
        ];
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function readAnnouncements(): BelongsToMany
    {
        return $this->belongsToMany(Announcement::class, 'announcement_reads')->withTimestamps();
    }

    public function unreadAnnouncementsCount(): int
    {
        return Announcement::whereDoesntHave('readers', fn ($q) => $q->where('users.id', $this->id))->count();
    }

    /** Events (announcements with an event date) from today up to 7 days ahead. */
    public function upcomingEvents(): \Illuminate\Support\Collection
    {
        return Announcement::whereNotNull('event_date')
            ->whereDate('event_date', '>=', now()->toDateString())
            ->whereDate('event_date', '<=', now()->addDays(7)->toDateString())
            ->orderBy('event_date')
            ->orderBy('title')
            ->get();
    }

    public function upcomingEventsCount(): int
    {
        return $this->upcomingEvents()->count();
    }

    /**
     * Birthdays coming up in the next $days days (today included).
     * Returns a list of ['user', 'date', 'days'] sorted by the nearest first.
     */
    public static function upcomingBirthdays(int $days = 30): \Illuminate\Support\Collection
    {
        $today = now()->startOfDay();

        return static::whereNotNull('birthday')->get()
            ->map(function (User $user) use ($today) {
                $month = $user->birthday->month;
                $day = $user->birthday->day;

                $next = \Carbon\Carbon::create($today->year, $month, 1)->startOfDay();
                $next->day(min($day, $next->daysInMonth));

                if ($next->lt($today)) {
                    $next = \Carbon\Carbon::create($today->year + 1, $month, 1)->startOfDay();
                    $next->day(min($day, $next->daysInMonth));
                }

                return ['user' => $user, 'date' => $next, 'days' => (int) $today->diffInDays($next)];
            })
            ->filter(fn ($row) => $row['days'] <= $days)
            ->sortBy('days')
            ->values();
    }

    /** People whose account was created in the last $days days. */
    public static function newJoiners(int $days = 30): \Illuminate\Support\Collection
    {
        return static::where('created_at', '>=', now()->subDays($days)->startOfDay())
            ->orderByDesc('created_at')
            ->get();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
