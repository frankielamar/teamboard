<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'details'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Record an action in the database and in storage/logs/laravel.log.
     * Logging must never break the app, so every error is swallowed.
     */
    public static function record(string $action, ?string $details = null, ?int $userId = null): void
    {
        try {
            $userId = $userId ?? auth()->id();

            static::create([
                'user_id' => $userId,
                'action' => $action,
                'details' => $details ? mb_substr($details, 0, 255) : null,
            ]);

            Log::info('activity: ' . $action, ['details' => $details, 'user_id' => $userId]);
        } catch (\Throwable $e) {
            // ignore
        }
    }
}
