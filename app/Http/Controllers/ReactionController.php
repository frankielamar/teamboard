<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Reaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReactionController extends Controller
{
    /** Clicking a reaction adds it, clicking it again removes it. */
    public function toggle(Request $request, Announcement $announcement)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(Reaction::TYPES))],
        ]);

        $match = [
            'user_id' => $request->user()->id,
            'announcement_id' => $announcement->id,
            'type' => $data['type'],
        ];

        $existing = Reaction::where($match)->first();

        if ($existing) {
            $existing->delete();
        } else {
            Reaction::create($match);
        }

        return redirect(route('announcements.show', $announcement) . '#reactions');
    }
}
