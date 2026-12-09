@csrf
<label for="title">Title</label>
<input type="text" id="title" name="title" value="{{ old('title', $announcement->title ?? '') }}" required>
@error('title')
    <span class="error" role="alert">{{ $message }}</span>
@enderror

<label for="body">Message</label>
<textarea id="body" name="body" rows="6" required>{{ old('body', $announcement->body ?? '') }}</textarea>
@error('body')
    <span class="error" role="alert">{{ $message }}</span>
@enderror

<button type="submit">Save</button>
