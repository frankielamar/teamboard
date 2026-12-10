@extends('layouts.app')

@section('title', 'Staff Directory - TeamBoard')

@section('content')
<div class="page-heading">
    <div>
        <h1>Staff <span class="hl">Directory</span></h1>
    </div>
    @if (auth()->user()->isAdmin())
        <a class="btn" href="{{ route('admin.staff.create') }}">
            <i data-lucide="user-plus"></i> Add new staff
        </a>
    @endif
</div>

<form method="GET" action="{{ route('staff.index') }}" class="card">
    <label for="search">Search by name, department or position</label>
    <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Try: Alice, IT, Developer">
    @if ($department)
        <input type="hidden" name="department" value="{{ $department }}">
    @endif
    <button type="submit"><i data-lucide="search"></i> Search</button>
</form>

<div class="chips" aria-label="Filter by department">
    <a class="chip {{ !$department ? 'active' : '' }}" href="{{ route('staff.index', array_filter(['search' => $search])) }}">All</a>
    @foreach ($departments as $dept)
        <a class="chip {{ $department === $dept ? 'active' : '' }}" href="{{ route('staff.index', array_filter(['search' => $search, 'department' => $dept])) }}">{{ $dept }}</a>
    @endforeach
</div>

<div class="staff-grid">
    @forelse ($staff as $member)
        <article class="staff-card">
            @include('partials.avatar', ['user' => $member, 'class' => 'staff-avatar'])
            <h2>{{ $member->name }}</h2>
            <p class="staff-role">{{ $member->position }}</p>
            <p class="staff-meta"><i data-lucide="building-2"></i> {{ $member->department }}</p>
            <p class="staff-meta"><i data-lucide="mail"></i> {{ $member->email }}</p>
            <p class="staff-meta"><i data-lucide="phone"></i> {{ $member->phone }}</p>
            @if ($member->role === 'admin')
                <span class="tag">Admin</span>
            @endif
        </article>
    @empty
        <p>No staff found.</p>
    @endforelse
</div>

{{ $staff->links() }}
@endsection
