@extends('layouts.app')

@section('title', $announcement->title . ' - TeamBoard')

@section('content')
<div class="card">
    <p class="meta-row">
        <span class="cat cat-{{ strtolower($announcement->category) }}">{{ $announcement->category }}</span>
        @if ($announcement->pinned)
            <span class="pin"><i data-lucide="pin"></i> Pinned</span>
        @endif
    </p>
    <h1>{{ $announcement->title }}</h1>
    <p>{{ $announcement->body }}</p>
    <small>Posted by {{ $announcement->user->name }} on {{ $announcement->created_at->format('d M Y') }}</small>

    @if (auth()->user()->isAdmin())
        <p>
            <a href="{{ route('announcements.edit', $announcement) }}">Edit</a>
        </p>
        <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?');">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    @endif
</div>
<p><a href="{{ route('announcements.index') }}">Back to announcements</a></p>
@endsection
