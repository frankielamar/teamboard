@extends('layouts.app')

@section('title', 'Dashboard - TeamBoard')

@section('content')
<h1>Welcome back, {{ auth()->user()->name }} 👋</h1>

<div class="stats">
    <div class="stat"><div class="num">{{ $staffCount }}</div><div class="lbl">Staff members</div></div>
    <div class="stat"><div class="num">{{ $departmentCount }}</div><div class="lbl">Departments</div></div>
    <div class="stat"><div class="num">{{ $announcementCount }}</div><div class="lbl">Announcements</div></div>
    <div class="stat"><div class="num">{{ $documentCount }}</div><div class="lbl">Shared documents</div></div>
</div>

<div class="two-col">
    <div class="card">
        <h2>Latest announcements</h2>
        @forelse ($latestAnnouncements as $announcement)
            <div class="list-item">
                <a href="{{ route('announcements.show', $announcement) }}">{{ $announcement->title }}</a>
                <small>{{ $announcement->user->name }} · {{ $announcement->created_at->diffForHumans() }}</small>
            </div>
        @empty
            <p>No announcements yet.</p>
        @endforelse
    </div>

    <div class="card">
        <h2>Recent documents</h2>
        @forelse ($latestDocuments as $document)
            <div class="list-item">
                <a href="{{ route('documents.download', $document) }}">{{ $document->title }}</a>
                <small>{{ $document->user->name }} · {{ $document->created_at->diffForHumans() }}</small>
            </div>
        @empty
            <p>No documents yet.</p>
        @endforelse
    </div>
</div>
@endsection
