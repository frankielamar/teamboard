@extends('layouts.app')

@section('title', 'New Announcement - TeamBoard')

@section('content')
<div class="card">
    <h1>New Announcement</h1>
    <form method="POST" action="{{ route('announcements.store') }}">
        @include('announcements._form')
    </form>
</div>
@endsection
