<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Only admins can do this.');

        $logs = ActivityLog::with('user')->latest()->paginate(20);

        return view('admin.activity.index', compact('logs'));
    }
}
