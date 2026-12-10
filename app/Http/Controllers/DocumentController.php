<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $category = $request->query('category');
        if (! in_array($category, Document::CATEGORIES, true)) {
            $category = null;
        }

        $sort = $request->query('sort') === 'popular' ? 'popular' : 'newest';

        $documents = Document::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('original_name', 'like', "%{$search}%");
                });
            })
            ->when($category, fn ($query) => $query->where('category', $category))
            ->when($sort === 'popular', fn ($query) => $query->orderByDesc('downloads'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('documents.index', compact('documents', 'search', 'category', 'sort'));
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', Rule::in(Document::CATEGORIES)],
            'file' => ['required', 'file', 'max:2048', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,jpg,jpeg,png'],
        ]);

        $file = $request->file('file');

        $request->user()->documents()->create([
            'title' => $data['title'],
            'category' => $data['category'] ?? 'General',
            'file_path' => $file->store('documents'),
            'original_name' => $file->getClientOriginalName(),
        ]);

        return redirect()->route('documents.index')
            ->with('success', 'Document uploaded.');
    }

    public function download(Document $document)
    {
        abort_unless(Storage::exists($document->file_path), 404);

        $document->increment('downloads');

        return Storage::download($document->file_path, $document->original_name);
    }

    public function destroy(Document $document)
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $document->user_id === $user->id, 403);

        Storage::delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', 'Document deleted.');
    }
}
