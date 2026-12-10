@extends('layouts.app')

@section('title', 'My Profile - TeamBoard')

@section('content')
<h1>My <span class="hl">Profile</span></h1>
@include('profile._photo')


<div class="card">
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        <label for="name">Full name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        @error('name') <span class="error" role="alert">{{ $message }}</span> @enderror

        <label for="email">Email (cannot be changed)</label>
        <input type="email" id="email" value="{{ $user->email }}" disabled>

        <label for="department">Department</label>
        <input type="text" id="department" name="department" value="{{ old('department', $user->department) }}">

        <label for="position">Position</label>
        <input type="text" id="position" name="position" value="{{ old('position', $user->position) }}">

        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">

        <label for="birthday">Birthday (optional)</label>
        <input type="date" id="birthday" name="birthday" value="{{ old('birthday', $user->birthday?->format('Y-m-d')) }}" max="{{ now()->toDateString() }}">
        @error('birthday') <span class="error" role="alert">{{ $message }}</span> @enderror

        <h2 style="margin-top:26px;">Change password (optional)</h2>
        <label for="current_password">Current password</label>
        <input type="password" id="current_password" name="current_password">
        @error('current_password') <span class="error" role="alert">{{ $message }}</span> @enderror

        <label for="password">New password</label>
        <input type="password" id="password" name="password" minlength="8">
        @error('password') <span class="error" role="alert">{{ $message }}</span> @enderror

        <label for="password_confirmation">Confirm new password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" minlength="8">

        <button type="submit"><i data-lucide="save"></i> Save changes</button>
    </form>
</div>
@endsection
