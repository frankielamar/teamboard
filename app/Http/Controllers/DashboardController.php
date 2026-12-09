<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Document;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'staffCount' => User::count(),
            'departmentCount' => User::whereNotNull('department')->distinct()->count('department'),
            'announcementCount' => Announcement::count(),
            'documentCount' => Document::count(),
            'latestAnnouncements' => Announcement::with('user')->latest()->take(5)->get(),
            'latestDocuments' => Document::with('user')->latest()->take(5)->get(),
        ]);
    }
}
