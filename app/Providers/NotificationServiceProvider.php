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

                $items = Announcement::with('user')
                    ->where('user_id', '!=', $uid)
                    ->whereNotIn('id', fn ($q) => $q->select('announcement_id')->from('announcement_reads')->where('user_id', $uid))
                    ->latest()
                    ->take(5)
                    ->get();
            } catch (\Throwable $e) {
                $items = collect();
            }

            $view->with('bellItems', $items);
        });
    }
}
