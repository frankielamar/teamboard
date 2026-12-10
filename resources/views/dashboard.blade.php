@extends('layouts.app')

@section('title', 'Dashboard - TeamBoard')

@section('content')
<section class="hero">
    <h1>Welcome back, <span class="hl">{{ auth()->user()->name }}</span></h1>
    <p>Your company news, staff and shared files in one place.</p>
</section>

<div class="stats">
    <div class="stat"><span class="badge"><i data-lucide="users"></i></span><div class="num">{{ $staffCount }}</div><div class="lbl">Staff members</div></div>
    <div class="stat"><span class="badge"><i data-lucide="building-2"></i></span><div class="num">{{ $departmentCount }}</div><div class="lbl">Departments</div></div>
    <div class="stat"><span class="badge"><i data-lucide="megaphone"></i></span><div class="num">{{ $announcementCount }}</div><div class="lbl">Announcements</div></div>
    <div class="stat"><span class="badge"><i data-lucide="file-text"></i></span><div class="num">{{ $documentCount }}</div><div class="lbl">Shared documents</div></div>
</div>

<div class="tiles">
    <a class="tile tile-dark" href="{{ route('announcements.index') }}">
        <small>Notice board</small>
        <strong>Read the latest announcements</strong>
    </a>
    <a class="tile tile-blue" href="{{ route('staff.index') }}">
        <small>Discover</small>
        <strong>Staff Directory</strong>
    </a>
    <a class="tile tile-lime" href="{{ route('documents.create') }}">
        <small>Share a file</small>
        <strong>Upload document</strong>
    </a>
</div>

<div class="two-col">
    <div class="card">
        <h2><i data-lucide="cake"></i> Upcoming <span class="hl">birthdays</span></h2>
        @forelse ($birthdays->take(6) as $b)
            <div class="list-item">
                <strong>{{ $b['user']->name }}</strong>
                <small>
                    {{ $b['user']->department }}
                    @if ($b['user']->department) · @endif
                    @if ($b['days'] === 0)
                        Today
                    @elseif ($b['days'] === 1)
                        Tomorrow
                    @else
                        {{ $b['date']->format('d M') }} (in {{ $b['days'] }} days)
                    @endif
                </small>
            </div>
        @empty
            <p>No birthdays in the next 30 days.</p>
        @endforelse
    </div>

    <div class="card">
        <h2><i data-lucide="user-plus"></i> New <span class="hl">joiners</span></h2>
        @forelse ($newJoiners->take(6) as $person)
            <div class="list-item">
                <strong>{{ $person->name }}</strong>
                <small>{{ $person->position ?: 'Staff' }}{{ $person->department ? ' · ' . $person->department : '' }} · joined {{ $person->created_at->diffForHumans() }}</small>
            </div>
        @empty
            <p>No new joiners in the last 30 days.</p>
        @endforelse
    </div>
</div>

<div class="two-col">
    <div class="card">
        <h2>Staff by <span class="hl">department</span></h2>
        @php($deptMax = max($byDepartment->max() ?? 1, 1))
        @forelse ($byDepartment as $dept => $total)
            <div class="bar-row">
                <span class="bar-label">{{ $dept }}</span>
                <div class="bar-track"><div class="bar-fill" style="width: {{ round($total / $deptMax * 100) }}%"></div></div>
                <span class="bar-val">{{ $total }}</span>
            </div>
        @empty
            <p>No department data yet.</p>
        @endforelse
    </div>

    <div class="card">
        <h2>Activity, <span class="hl">last 6 weeks</span></h2>
        <div class="cols" role="img" aria-label="Announcements and documents per week for the last six weeks">
            @foreach ($weekly as $w)
                <div class="col-group">
                    <div class="col-bars">
                        <div class="col-bar a" style="height: {{ round($w['announcements'] / $weeklyMax * 100) }}%" title="{{ $w['announcements'] }} announcements"></div>
                        <div class="col-bar d" style="height: {{ round($w['documents'] / $weeklyMax * 100) }}%" title="{{ $w['documents'] }} documents"></div>
                    </div>
                    <span class="col-label">{{ $w['label'] }}</span>
                </div>
            @endforeach
        </div>
        <p class="legend"><span class="dot a"></span> Announcements <span class="dot d"></span> Documents</p>
    </div>
</div>

<div class="two-col">
    <div class="card">
        <h2>Latest <span class="hl">announcements</span></h2>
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
        <h2>Recent <span class="hl">documents</span></h2>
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
