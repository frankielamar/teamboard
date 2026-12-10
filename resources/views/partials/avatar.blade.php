@php
    $initials = collect(explode(' ', trim($user->name)))->filter()->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
@endphp
@if ($user->avatar_path)
    <img class="{{ $class ?? 'avatar' }} avatar-img" src="{{ route('avatar.show', $user) }}?v={{ $user->updated_at?->timestamp }}" alt="">
@else
    <div class="{{ $class ?? 'avatar' }}">{{ $initials }}</div>
@endif
