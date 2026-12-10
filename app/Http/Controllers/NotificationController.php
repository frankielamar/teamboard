<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function readAll()
    {
        $uid = auth()->id();

        $ids = Announcement::where('user_id', '!=', $uid)
            ->whereNotIn('id', fn ($q) => $q->select('announcement_id')->from('announcement_reads')->where('user_id', $uid))
            ->pluck('id');

        $rows = $ids->map(fn ($id) => [
            'user_id' => $uid,
            'announcement_id' => $id,
            'created_at' => now(),
            'updated_at' => now(),
        ])->all();

        DB::table('announcement_reads')->insertOrIgnore($rows);

        return back()->with('success', 'All announcements marked as read.');
    }
}
