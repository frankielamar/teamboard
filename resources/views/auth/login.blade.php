@extends('layouts.app')

@section('title', 'Sign in - TeamBoard')

@section('content')
<div class="card">
    <h1>Sign in to TeamBoard</h1>
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <span class="error" role="alert">{{ $message }}</span>
        @enderror

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Sign in</button>
    </form>
</div>
@endsection
