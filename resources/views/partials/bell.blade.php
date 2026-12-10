@php
    $upcoming = auth()->user()->upcomingEvents();
    $bellTotal = ($unreadCount ?? 0) + $upcoming->count();
@endphp
<div class="bell" id="bell">
    <button type="button" class="bell-btn" id="bellBtn" aria-haspopup="true" aria-expanded="false" aria-controls="bellPanel" aria-label="Notifications, {{ $bellTotal }} new">
        <i data-lucide="bell"></i>
        @if ($bellTotal > 0)
            <span class="bell-count">{{ $bellTotal > 9 ? '9+' : $bellTotal }}</span>
        @endif
    </button>

    <div class="bell-panel" id="bellPanel" hidden>
        <div class="bell-head">
            <strong>Notifications</strong>
            @if (($unreadCount ?? 0) > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="bell-link">Mark all read</button>
                </form>
            @endif
        </div>

        @if ($upcoming->isNotEmpty())
            <p style="margin:8px 12px 4px; font-size:.75rem; font-weight:700; opacity:.7;">Events this week</p>
            @foreach ($upcoming as $event)
                <a class="bell-item" href="{{ route('announcements.show', $event) }}">
                    <span class="bell-dot"></span>
                    <span>
                        <strong>{{ $event->title }}</strong>
                        <small>{{ $event->event_date->isToday() ? 'Today' : ($event->event_date->isTomorrow() ? 'Tomorrow' : $event->event_date->format('D, d M')) }}</small>
                    </span>
                </a>
            @endforeach
            <p style="margin:8px 12px 4px; font-size:.75rem; font-weight:700; opacity:.7;">Announcements</p>
        @endif

        @forelse (($bellItems ?? []) as $item)
            <a class="bell-item" href="{{ route('announcements.show', $item) }}">
                <span class="bell-dot"></span>
                <span>
                    <strong>{{ $item->title }}</strong>
                    <small>{{ $item->user->name ?? 'Admin' }} · {{ $item->created_at->diffForHumans() }}</small>
                </span>
            </a>
        @empty
            <p class="bell-empty">You are all caught up.</p>
        @endforelse

        <a class="bell-all" href="{{ route('announcements.index') }}">View all announcements</a>
        <a class="bell-all" href="{{ route('calendar.index') }}">View calendar</a>
    </div>
</div>

<script>
(function () {
    var btn = document.getElementById('bellBtn');
    var panel = document.getElementById('bellPanel');
    if (!btn || !panel) { return; }

    function close() {
        panel.hidden = true;
        btn.setAttribute('aria-expanded', 'false');
    }

    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        var opening = panel.hidden;
        panel.hidden = !opening;
        btn.setAttribute('aria-expanded', opening ? 'true' : 'false');
    });

    document.addEventListener('click', function (e) {
        if (!panel.contains(e.target)) { close(); }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { close(); }
    });
})();
</script>
