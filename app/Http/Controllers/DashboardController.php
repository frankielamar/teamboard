<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Staff per department, biggest first
        $byDepartment = User::whereNotNull('department')
            ->select('department', DB::raw('count(*) as total'))
            ->groupBy('department')
            ->orderByDesc('total')
            ->pluck('total', 'department');

        // Announcements and documents per week, last 6 weeks (oldest first)
        $weekly = collect(range(5, 0))->map(function ($i) {
            $start = now()->startOfWeek()->subWeeks($i);
            $end = $start->copy()->endOfWeek();

            return [
                'label' => $start->format('d M'),
                'announcements' => Announcement::whereBetween('created_at', [$start, $end])->count(),
                'documents' => Document::whereBetween('created_at', [$start, $end])->count(),
            ];
        });

        $weeklyMax = max($weekly->max(fn ($w) => max($w['announcements'], $w['documents'])), 1);

        return view('dashboard', [
            'staffCount' => User::count(),
            'departmentCount' => $byDepartment->count(),
            'announcementCount' => Announcement::count(),
            'documentCount' => Document::count(),
            'latestAnnouncements' => Announcement::with('user')->latest()->take(5)->get(),
            'latestDocuments' => Document::with('user')->latest()->take(5)->get(),
            'byDepartment' => $byDepartment,
            'weekly' => $weekly,
            'weeklyMax' => $weeklyMax,
            'birthdays' => User::upcomingBirthdays(30),
            'newJoiners' => User::newJoiners(30),
        ]);
    }
}
