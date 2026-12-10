<?php

namespace App\Providers;

use App\Models\Announcement;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class NotificationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            if (! auth()->check()) {
                return;
            }

            try {
                $uid = auth()->id();

                $unread = Announcement::where('user_id', '!=', $uid)
                    ->whereNotIn('id', fn ($q) => $q->select('announcement_id')->from('announcement_reads')->where('user_id', $uid));

                $count = (clone $unread)->count();
                $items = (clone $unread)->with('user')->latest()->take(5)->get();
            } catch (\Throwable $e) {
                $count = 0;
                $items = collect();
            }

            $view->with('unreadCount', $count)->with('bellItems', $items);
        });
    }
}
