<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\StaffAdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('landing'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/avatars/{user}', [\App\Http\Controllers\AvatarController::class, 'show'])->name('avatar.show');
    Route::post('/profile/photo', [\App\Http\Controllers\AvatarController::class, 'store'])->name('profile.photo.store');
    Route::delete('/profile/photo', [\App\Http\Controllers\AvatarController::class, 'destroy'])->name('profile.photo.destroy');
    Route::post('/announcements/{announcement}/react', [\App\Http\Controllers\ReactionController::class, 'toggle'])->middleware('throttle:60,1')->name('announcements.react');
    Route::get('/search', \App\Http\Controllers\SearchController::class)->middleware('throttle:60,1')->name('search');
    Route::get('/calendar', [\App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::resource('announcements', AnnouncementController::class);
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::resource('documents', DocumentController::class)->only(['index', 'create', 'store', 'destroy']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/export/staff', [ExportController::class, 'staff'])->name('export.staff');
        Route::get('/activity', [ActivityLogController::class, 'index'])->name('activity.index');
        Route::resource('staff', StaffAdminController::class)->except(['show']);
    });
});
