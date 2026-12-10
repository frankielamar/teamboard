@extends('layouts.app')

@section('title', 'Documents - TeamBoard')

@section('content')
<h1>Shared <span class="hl">Documents</span></h1>

<p><a class="btn" href="{{ route('documents.create') }}"><i data-lucide="upload"></i> Upload a document</a></p>

@php
    $link = fn (array $over = []) => array_filter(
        array_merge(['search' => $search, 'category' => $category, 'sort' => $sort === 'popular' ? 'popular' : null], $over),
        fn ($v) => $v !== null && $v !== ''
    );
@endphp

<form method="GET" action="{{ route('documents.index') }}" class="card">
    <label for="search">Search documents</label>
    <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Title or file name">
    @if ($category)
        <input type="hidden" name="category" value="{{ $category }}">
    @endif
    @if ($sort === 'popular')
        <input type="hidden" name="sort" value="popular">
    @endif
    <button type="submit"><i data-lucide="search"></i> Search</button>
</form>

<div class="chips" aria-label="Filter by category">
    <a class="chip {{ ! $category ? 'active' : '' }}" href="{{ route('documents.index', $link(['category' => null])) }}">All</a>
    @foreach (\App\Models\Document::CATEGORIES as $cat)
        <a class="chip {{ $category === $cat ? 'active' : '' }}" href="{{ route('documents.index', $link(['category' => $cat])) }}">{{ $cat }}</a>
    @endforeach
</div>

<div class="chips" aria-label="Sort documents">
    <a class="chip {{ $sort !== 'popular' ? 'active' : '' }}" href="{{ route('documents.index', $link(['sort' => null])) }}">Newest</a>
    <a class="chip {{ $sort === 'popular' ? 'active' : '' }}" href="{{ route('documents.index', $link(['sort' => 'popular'])) }}">Most downloaded</a>
</div>

@forelse ($documents as $document)
    @php
        $ext = strtolower(pathinfo($document->original_name, PATHINFO_EXTENSION));
        $icon = match (true) {
            in_array($ext, ['jpg', 'jpeg', 'png']) => 'image',
            in_array($ext, ['xls', 'xlsx']) => 'table',
            in_array($ext, ['ppt', 'pptx']) => 'presentation',
            default => 'file-text',
        };
    @endphp
    <div class="card doc-card">
        <div class="doc-icon"><i data-lucide="{{ $icon }}"></i></div>
        <div class="doc-body">
            <h2>{{ $document->title }} <span class="tag doc-tag">{{ $document->category }}</span></h2>
            <p class="doc-file">{{ $document->original_name }} <span class="ext">{{ strtoupper($ext) }}</span></p>
            <small>Uploaded by {{ $document->user->name }} on {{ $document->created_at->format('d M Y') }} · {{ $document->downloads }} {{ \Illuminate\Support\Str::plural('download', $document->downloads) }}</small>
            <p>
                <a class="btn" href="{{ route('documents.download', $document) }}"><i data-lucide="download"></i> Download</a>
            </p>
            @if (auth()->user()->isAdmin() || $document->user_id === auth()->id())
                <form method="POST" action="{{ route('documents.destroy', $document) }}" onsubmit="return confirm('Delete this document?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-link">Delete</button>
                </form>
            @endif
        </div>
    </div>
@empty
    <p>No documents found.</p>
@endforelse

{{ $documents->links() }}
@endsection
