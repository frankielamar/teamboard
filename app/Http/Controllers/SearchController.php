<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        if (mb_strlen($q) < 2) {
            return response()->json(['staff' => [], 'announcements' => [], 'documents' => []]);
        }

        // Escape LIKE wildcards so "%" and "_" are searched as plain characters
        $like = '%' . addcslashes(mb_substr($q, 0, 60), '%_\\') . '%';

        $staff = User::where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('department', 'like', $like)
                    ->orWhere('position', 'like', $like)
                    ->orWhere('email', 'like', $like);
            })
            ->orderBy('name')
            ->limit(5)
            ->get(['id', 'name', 'department', 'position'])
            ->map(fn ($u) => [
                'title' => $u->name,
                'subtitle' => collect([$u->position, $u->department])->filter()->implode(' · '),
                'url' => route('staff.index', ['search' => $u->name]),
            ]);

        $announcements = Announcement::where(function ($w) use ($like) {
                $w->where('title', 'like', $like)->orWhere('body', 'like', $like);
            })
            ->latest()
            ->limit(5)
            ->get(['id', 'title'])
            ->map(fn ($a) => [
                'title' => $a->title,
                'subtitle' => 'Announcement',
                'url' => route('announcements.show', $a),
            ]);

        $documents = Document::where(function ($w) use ($like) {
                $w->where('title', 'like', $like)->orWhere('original_name', 'like', $like);
            })
            ->latest()
            ->limit(5)
            ->get(['id', 'title', 'original_name'])
            ->map(fn ($d) => [
                'title' => $d->title,
                'subtitle' => $d->original_name,
                'url' => route('documents.download', $d),
            ]);

        return response()->json([
            'staff' => $staff,
            'announcements' => $announcements,
            'documents' => $documents,
        ]);
    }
}
