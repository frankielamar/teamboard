<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = (string) $request->query('month', '');

        // Only accept YYYY-MM, otherwise fall back to the current month.
        if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $current = Carbon::createFromFormat('!Y-m', $month);
        } else {
            $current = now()->startOfMonth();
        }

        $start = $current->copy()->startOfMonth();
        $end = $current->copy()->endOfMonth();

        // The "visible" scope on Announcement already hides scheduled or
        // expired posts from staff, so the calendar follows the same rules.
        $list = Announcement::with('user')
            ->whereNotNull('event_date')
            ->whereDate('event_date', '>=', $start->toDateString())
            ->whereDate('event_date', '<=', $end->toDateString())
            ->orderBy('event_date')
            ->orderBy('title')
            ->get();

        $events = $list->groupBy(fn ($a) => $a->event_date->format('Y-m-d'));

        // Build the grid: weeks start on Monday.
        $cells = array_fill(0, $start->dayOfWeekIso - 1, null);
        for ($d = 1; $d <= $start->daysInMonth; $d++) {
            $cells[] = $start->copy()->day($d);
        }
        while (count($cells) % 7 !== 0) {
            $cells[] = null;
        }
        $weeks = array_chunk($cells, 7);

        $prev = $start->copy()->subMonthNoOverflow()->format('Y-m');
        $next = $start->copy()->addMonthNoOverflow()->format('Y-m');
        $isCurrentMonth = $start->isSameMonth(now());

        return view('calendar.index', compact(
            'current', 'weeks', 'events', 'list', 'prev', 'next', 'isCurrentMonth'
        ));
    }
}
