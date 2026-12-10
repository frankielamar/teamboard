@extends('layouts.app')

@section('title', 'Announcements - TeamBoard')

@section('content')
<h1><span class="hl">Announcements</span></h1>

@if (auth()->user()->isAdmin())
    <p><a class="btn" href="{{ route('announcements.create') }}"><i data-lucide="square-pen"></i> Post new announcement</a></p>
@endif

<div class="chips" aria-label="Filter by category">
    <a class="chip {{ !$category ? 'active' : '' }}" href="{{ route('announcements.index') }}">All</a>
    @foreach ($categories as $cat)
        <a class="chip {{ $category === $cat ? 'active' : '' }}" href="{{ route('announcements.index', ['category' => $cat]) }}">{{ $cat }}</a>
    @endforeach
</div>

@php $readIds = auth()->user()->readAnnouncements()->pluck('announcements.id')->all(); @endphp
@forelse ($announcements as $announcement)
    <div class="card {{ $announcement->pinned ? 'pinned' : '' }}">
        <p class="meta-row">
            <span class="cat cat-{{ strtolower($announcement->category) }}">{{ $announcement->category }}</span>
            @unless (in_array($announcement->id, $readIds))<span class="new-tag">New</span>@endunless
            @if ($announcement->pinned)
                <span class="pin"><i data-lucide="pin"></i> Pinned</span>
            @endif
            @if (auth()->user()->isAdmin() && $announcement->scheduleStatus())
                <span class="cat cat-{{ strtolower($announcement->scheduleStatus()) }}">{{ $announcement->scheduleStatus() }}</span>
            @endif
        </p>
        <h2><a href="{{ route('announcements.show', $announcement) }}">{{ $announcement->title }}</a></h2>
        <p>{{ \Illuminate\Support\Str::limit($announcement->body, 150) }}</p>
        <small>Posted by {{ $announcement->user->name }} on {{ $announcement->created_at->format('d M Y') }}</small>
    </div>
@empty
    <p>No announcements found.</p>
@endforelse

{{ $announcements->links() }}
@endsection
