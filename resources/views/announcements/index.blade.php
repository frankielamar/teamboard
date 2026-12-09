@extends('layouts.app')

@section('title', 'Announcements - TeamBoard')

@section('content')
<h1>Announcements</h1>

@if (auth()->user()->isAdmin())
    <p><a href="{{ route('announcements.create') }}">+ Post new announcement</a></p>
@endif

@forelse ($announcements as $announcement)
    <div class="card">
        <h2><a href="{{ route('announcements.show', $announcement) }}">{{ $announcement->title }}</a></h2>
        <p>{{ \Illuminate\Support\Str::limit($announcement->body, 150) }}</p>
        <small>Posted by {{ $announcement->user->name }} on {{ $announcement->created_at->format('d M Y') }}</small>
    </div>
@empty
    <p>No announcements yet.</p>
@endforelse

{{ $announcements->links() }}
@endsection
