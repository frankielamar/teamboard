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

<label for="event_date">Event date (optional)</label>
<input type="date" id="event_date" name="event_date" value="{{ old('event_date', ($announcement->event_date ?? null)?->format('Y-m-d')) }}">
<small>If set, this announcement also appears on the calendar.</small>
@error('event_date')
    <span class="error" role="alert">{{ $message }}</span>
@enderror

<label for="publish_at">Show from (optional)</label>
<input type="datetime-local" id="publish_at" name="publish_at" value="{{ old('publish_at', ($announcement->publish_at ?? null)?->format('Y-m-d\TH:i')) }}">
<small>Leave empty to publish immediately.</small>
@error('publish_at')
    <span class="error" role="alert">{{ $message }}</span>
@enderror

<label for="expires_at">Hide after (optional)</label>
<input type="datetime-local" id="expires_at" name="expires_at" value="{{ old('expires_at', ($announcement->expires_at ?? null)?->format('Y-m-d\TH:i')) }}">
<small>Leave empty to keep it up until an admin deletes it.</small>
@error('expires_at')
    <span class="error" role="alert">{{ $message }}</span>
@enderror

<label class="check">
    <input type="checkbox" name="pinned" value="1" @checked(old('pinned', $announcement->pinned ?? false))>
    Pin this announcement to the top
</label>

<button type="submit"><i data-lucide="save"></i> Save</button>
