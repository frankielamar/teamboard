<div class="card photo-card">
    @include('partials.avatar', ['user' => auth()->user(), 'class' => 'avatar avatar-xl'])
    <div class="photo-actions">
        <h2>Profile photo</h2>
        <p class="photo-hint">JPG, PNG or WebP, up to 2 MB.</p>

        <form method="POST" action="{{ route('profile.photo.store') }}" enctype="multipart/form-data" class="photo-form">
            @csrf
            <label for="photo" class="sr-only">Choose a photo</label>
            <input type="file" id="photo" name="photo" accept="image/png,image/jpeg,image/webp" required>
            @error('photo')
                <span class="error" role="alert">{{ $message }}</span>
            @enderror
            <button type="submit"><i data-lucide="upload"></i> Upload photo</button>
        </form>

        @if (auth()->user()->avatar_path)
            <form method="POST" action="{{ route('profile.photo.destroy') }}" onsubmit="return confirm('Remove your profile photo?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger"><i data-lucide="trash-2"></i> Remove photo</button>
            </form>
        @endif
    </div>
</div>
