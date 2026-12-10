@extends('layouts.app')

@section('title', 'Upload Document - TeamBoard')

@section('content')
<h1>Upload a <span class="hl">document</span></h1>

<div class="card">
    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
        @csrf
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Staff handbook 2026" required>
        @error('title')
            <span class="error" role="alert">{{ $message }}</span>
        @enderror

        <label for="category">Category</label>
        <select id="category" name="category">
            @foreach (\App\Models\Document::CATEGORIES as $cat)
                <option value="{{ $cat }}" @selected(old('category', 'General') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')
            <span class="error" role="alert">{{ $message }}</span>
        @enderror

        <label for="file" class="sr-only">File</label>
        <div class="dropzone" id="dropzone">
            <input type="file" id="file" name="file" required>
            <div class="dz-inner">
                <i data-lucide="cloud-upload" class="dz-icon"></i>
                <span class="dz-btn"><i data-lucide="file-plus"></i> Choose file</span>
                <p class="dz-text">or drop a file here</p>
                <p class="dz-hint">PDF, Word, Excel, PowerPoint, TXT, JPG or PNG. Max 2 MB.</p>
            </div>
        </div>

        <div class="file-preview" id="filePreview" hidden>
            <span class="file-ext" id="fileExt"></span>
            <div class="file-meta">
                <strong id="fileName"></strong>
                <small id="fileSize"></small>
            </div>
            <button type="button" class="file-remove" id="fileRemove">Remove</button>
        </div>
        <p class="error" id="fileWarn" role="alert" hidden></p>
        @error('file')
            <span class="error" role="alert">{{ $message }}</span>
        @enderror

        <button type="submit"><i data-lucide="upload"></i> Upload</button>
    </form>
</div>
<p><a href="{{ route('documents.index') }}">Back to documents</a></p>

<script>
(function () {
    var input = document.getElementById('file');
    var zone = document.getElementById('dropzone');
    if (!input || !zone) { return; }

    var preview = document.getElementById('filePreview');
    var extEl = document.getElementById('fileExt');
    var nameEl = document.getElementById('fileName');
    var sizeEl = document.getElementById('fileSize');
    var warn = document.getElementById('fileWarn');
    var removeBtn = document.getElementById('fileRemove');

    var MAX = 2 * 1024 * 1024;
    var ALLOWED = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'jpg', 'jpeg', 'png'];

    function formatSize(bytes) {
        if (bytes < 1024 * 1024) { return Math.max(1, Math.round(bytes / 1024)) + ' KB'; }
        return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
    }

    function showFile() {
        var file = input.files && input.files[0];
        warn.hidden = true;

        if (!file) {
            preview.hidden = true;
            zone.classList.remove('has-file');
            return;
        }

        var ext = (file.name.split('.').pop() || '').toLowerCase();
        extEl.textContent = ext.slice(0, 4);
        nameEl.textContent = file.name;
        sizeEl.textContent = formatSize(file.size);
        preview.hidden = false;
        zone.classList.add('has-file');

        if (file.size > MAX) {
            warn.textContent = 'This file is over 2 MB. Please choose a smaller one.';
            warn.hidden = false;
        } else if (ALLOWED.indexOf(ext) === -1) {
            warn.textContent = 'This file type is not allowed.';
            warn.hidden = false;
        }
    }

    input.addEventListener('change', showFile);

    ['dragenter', 'dragover'].forEach(function (name) {
        zone.addEventListener(name, function () { zone.classList.add('drag'); });
    });
    ['dragleave', 'drop'].forEach(function (name) {
        zone.addEventListener(name, function () { zone.classList.remove('drag'); });
    });

    removeBtn.addEventListener('click', function () {
        input.value = '';
        showFile();
    });
})();
</script>
@endsection
