@csrf
<label for="title">Title</label>
<input type="text" id="title" name="title" value="{{ old('title', $announcement->title ?? '') }}" required>
@error('title')
    <span class="error" role="alert">{{ $message }}</span>
@enderror

<label for="category">Category</label>
<select id="category" name="category">
    @foreach (\App\Models\Announcement::CATEGORIES as $cat)
        <option value="{{ $cat }}" @selected(old('category', $announcement->category ?? 'General') === $cat)>{{ $cat }}</option>
    @endforeach
</select>
@error('category')
    <span class="error" role="alert">{{ $message }}</span>
@enderror

<label for="body">Message</label>
<textarea id="body" name="body" rows="6" required>{{ old('body', $announcement->body ?? '') }}</textarea>
@error('body')
    <span class="error" role="alert">{{ $message }}</span>
@enderror

<label class="check">
    <input type="checkbox" name="pinned" value="1" @checked(old('pinned', $announcement->pinned ?? false))>
    Pin this announcement to the top
</label>

<button type="submit"><i data-lucide="save"></i> Save</button>
