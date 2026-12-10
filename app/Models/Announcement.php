<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Announcement extends Model
{
    use HasFactory;

    public const CATEGORIES = ['General', 'Urgent', 'Event', 'HR'];

    protected $fillable = ['user_id', 'title', 'body', 'category', 'pinned', 'publish_at', 'expires_at', 'event_date'];

    protected function casts(): array
    {
        return [
            'pinned' => 'boolean',
            'publish_at' => 'datetime',
            'expires_at' => 'datetime',
            'event_date' => 'date:Y-m-d',
        ];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('visible', function (Builder $builder) {
            $user = auth()->user();

            if ($user && $user->isAdmin()) {
                return;
            }

            $builder
                ->where(function ($q) {
                    $q->whereNull('announcements.publish_at')
                      ->orWhere('announcements.publish_at', '<=', now());
                })
                ->where(function ($q) {
                    $q->whereNull('announcements.expires_at')
                      ->orWhere('announcements.expires_at', '>', now());
                });
        });
    }

    /** "Scheduled", "Expired" or null when the announcement is live. */
    public function scheduleStatus(): ?string
    {
        if ($this->publish_at && $this->publish_at->isFuture()) {
            return 'Scheduled';
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return 'Expired';
        }
        return null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function readers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'announcement_reads')->withTimestamps();
    }
}
