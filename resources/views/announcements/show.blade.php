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

    @include('announcements._reactions')

    @if (auth()->user()->isAdmin())
        <div class="actions-row">
            <a class="btn btn-edit" href="{{ route('announcements.edit', $announcement) }}"><i data-lucide="pencil"></i> Edit</a>
            <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger"><i data-lucide="trash-2"></i> Delete</button>
            </form>
        </div>
    @endif
</div>
<p><a href="{{ route('announcements.index') }}">Back to announcements</a></p>
@endsection
