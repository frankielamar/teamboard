<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Only admins can do this.');
    }

    private function rules(): array
    {
        $expires = ['nullable', 'date'];
        if (request()->filled('publish_at')) {
            $expires[] = 'after:publish_at';
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'category' => ['nullable', Rule::in(Announcement::CATEGORIES)],
            'publish_at' => ['nullable', 'date'],
            'expires_at' => $expires,
            'event_date' => ['nullable', 'date'],
        ];
    }

    public function index(Request $request)
    {
        $category = $request->query('category');
        if (!in_array($category, Announcement::CATEGORIES, true)) {
            $category = null;
        }

        $announcements = Announcement::with('user')
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderByDesc('pinned')
            ->orderByRaw('COALESCE(announcements.publish_at, announcements.created_at) DESC')
            ->paginate(10)
            ->withQueryString();

        $categories = Announcement::CATEGORIES;

        return view('announcements.index', compact('announcements', 'category', 'categories'));
    }

    public function create()
    {
        $this->ensureAdmin();
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate($this->rules());
        $data['category'] = $data['category'] ?? 'General';
        $data['pinned'] = $request->boolean('pinned');

        $request->user()->announcements()->create($data);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement posted.');
    }

    public function show(Announcement $announcement)
    {
        auth()->user()->readAnnouncements()->syncWithoutDetaching([$announcement->id]);

        return view('announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        $this->ensureAdmin();
        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $this->ensureAdmin();

        $data = $request->validate($this->rules());
        $data['category'] = $data['category'] ?? 'General';
        $data['pinned'] = $request->boolean('pinned');

        $announcement->update($data);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->ensureAdmin();
        $announcement->delete();

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement deleted.');
    }
}
