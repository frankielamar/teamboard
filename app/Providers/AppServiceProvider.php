<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(Login::class, fn ($e) => ActivityLog::record('login', $e->user->email, $e->user->id));
        Event::listen(Logout::class, fn ($e) => $e->user ? ActivityLog::record('logout', $e->user->email, $e->user->id) : null);
        Event::listen(Failed::class, fn ($e) => ActivityLog::record('login.failed', $e->credentials['email'] ?? null, null));

        Announcement::created(fn ($a) => ActivityLog::record('announcement.posted', $a->title));
        Announcement::updated(fn ($a) => ActivityLog::record('announcement.updated', $a->title));
        Announcement::deleted(fn ($a) => ActivityLog::record('announcement.deleted', $a->title));

        Document::created(fn ($d) => ActivityLog::record('document.uploaded', $d->title));
        Document::deleted(fn ($d) => ActivityLog::record('document.deleted', $d->title));

        User::created(fn ($u) => ActivityLog::record('staff.added', $u->name));
        User::deleted(fn ($u) => ActivityLog::record('staff.deleted', $u->name));
    }
}
