@extends('layouts.app')

@section('title', ($member->exists ? 'Edit' : 'Add') . ' Staff - TeamBoard')

@section('content')
<h1>{{ $member->exists ? 'Edit' : 'Add' }} <span class="hl">staff member</span></h1>

<div class="card">
    <form method="POST" action="{{ $member->exists ? route('admin.staff.update', $member) : route('admin.staff.store') }}">
        @csrf
        @if ($member->exists) @method('PUT') @endif

        <label for="name">Full name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $member->name) }}" required>
        @error('name') <span class="error" role="alert">{{ $message }}</span> @enderror

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $member->email) }}" required>
        @error('email') <span class="error" role="alert">{{ $message }}</span> @enderror

        <label for="password">Password {{ $member->exists ? '(leave empty to keep the current one)' : '' }}</label>
        <input type="password" id="password" name="password" {{ $member->exists ? '' : 'required' }} minlength="8">
        @error('password') <span class="error" role="alert">{{ $message }}</span> @enderror

        <label for="department">Department</label>
        <input type="text" id="department" name="department" value="{{ old('department', $member->department) }}">

        <label for="position">Position</label>
        <input type="text" id="position" name="position" value="{{ old('position', $member->position) }}">

        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $member->phone) }}">

        <label for="birthday">Birthday (optional)</label>
        <input type="date" id="birthday" name="birthday" value="{{ old('birthday', $member->birthday?->format('Y-m-d')) }}" max="{{ now()->toDateString() }}">
        @error('birthday') <span class="error" role="alert">{{ $message }}</span> @enderror

        <label for="role">Account role</label>
        <select id="role" name="role">
            <option value="staff" @selected(old('role', $member->role ?? 'staff') === 'staff')>Staff — directory access only</option>
            <option value="admin" @selected(old('role', $member->role) === 'admin')>Admin — can manage staff and create announcements</option>
        </select>
        @error('role') <span class="error" role="alert">{{ $message }}</span> @enderror

        <button type="submit"><i data-lucide="save"></i> Save</button>
    </form>
</div>
<p><a href="{{ route('admin.staff.index') }}">Back to staff list</a></p>
@endsection
