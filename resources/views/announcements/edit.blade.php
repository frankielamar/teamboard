@extends('layouts.app')

@section('title', 'Edit Announcement - TeamBoard')

@section('content')
<div class="card">
    <h1>Edit Announcement</h1>
    <form method="POST" action="{{ route('announcements.update', $announcement) }}">
        @method('PUT')
        @include('announcements._form')
    </form>
</div>
@endsection
