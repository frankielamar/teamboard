@extends('layouts.app')

@section('title', 'Upload Document - TeamBoard')

@section('content')
<div class="card">
    <h1>Upload a Document</h1>
    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
        @csrf
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" required>
        @error('title')
            <span class="error" role="alert">{{ $message }}</span>
        @enderror

        <label for="file">File (max 2MB: pdf, doc, docx, xls, xlsx, ppt, pptx, txt, jpg, png)</label>
        <input type="file" id="file" name="file" required>
        @error('file')
            <span class="error" role="alert">{{ $message }}</span>
        @enderror

        <button type="submit">Upload</button>
    </form>
</div>
<p><a href="{{ route('documents.index') }}">Back to documents</a></p>
@endsection
