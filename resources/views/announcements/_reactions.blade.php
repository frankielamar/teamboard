<div class="reactions" id="reactions">
    @foreach (\App\Models\Reaction::summary($announcement->id, auth()->id()) as $r)
        <form method="POST" action="{{ route('announcements.react', $announcement) }}">
            @csrf
            <input type="hidden" name="type" value="{{ $r['type'] }}">
            <button type="submit" class="react-btn {{ $r['mine'] ? 'on' : '' }}" aria-pressed="{{ $r['mine'] ? 'true' : 'false' }}" aria-label="{{ $r['label'] }}, {{ $r['count'] }}">
                <i data-lucide="{{ $r['icon'] }}"></i> <span>{{ $r['count'] }}</span>
            </button>
        </form>
    @endforeach
</div>
