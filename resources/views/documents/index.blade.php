@extends('layouts.app')

@section('title', 'Documents - TeamBoard')

@section('content')
<h1>Shared Documents</h1>

<p><a href="{{ route('documents.create') }}">+ Upload a document</a></p>

@forelse ($documents as $document)
    <div class="card">
        <h2>{{ $document->title }}</h2>
        <p>File: {{ $document->original_name }}</p>
        <small>Uploaded by {{ $document->user->name }} on {{ $document->created_at->format('d M Y') }}</small>
        <p>
            <a href="{{ route('documents.download', $document) }}">Download</a>
        </p>

        @if (auth()->user()->isAdmin() || $document->user_id === auth()->id())
            <form method="POST" action="{{ route('documents.destroy', $document) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        @endif
    </div>
@empty
    <p>No documents shared yet.</p>
@endforelse

{{ $documents->links() }}
@endsection
