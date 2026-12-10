@extends('layouts.app')

@section('title', 'Calendar - TeamBoard')

@section('content')
<style>
    .cal-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
    .cal-head h1 { margin: 0; }
    .cal-nav { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .cal-wrap { overflow-x: auto; padding: 10px; }
    table.cal { width: 100%; min-width: 640px; border-collapse: collapse; table-layout: fixed; }
    table.cal th { text-align: left; padding: 8px; font-size: .85rem; opacity: .8; }
    table.cal td { vertical-align: top; height: 96px; padding: 6px; border: 1px solid var(--border, rgba(127,127,127,.3)); }
    table.cal td.empty { opacity: .35; }
    table.cal td.today { outline: 2px solid var(--accent, #7aa2f7); outline-offset: -2px; }
    .day-num { display: block; font-weight: 700; font-size: .85rem; margin-bottom: 4px; }
    .cal-event { display: block; margin-top: 3px; padding: 2px 6px; font-size: .78rem; border-left: 3px solid var(--accent, #7aa2f7); background: rgba(127,127,127,.15); border-radius: 4px; text-decoration: none; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cal-list { margin: 0; padding: 0; list-style: none; }
    .cal-list li { padding: 8px 0; border-bottom: 1px solid var(--border, rgba(127,127,127,.3)); }
    .cal-list li:last-child { border-bottom: 0; }
    .sr-only { position: absolute; left: -9999px; }
</style>

<div class="cal-head">
    <h1><span class="hl">Calendar</span></h1>
    <div class="cal-nav">
        <a class="btn" href="{{ route('calendar.index', ['month' => $prev]) }}" aria-label="Previous month">Previous</a>
        <strong>{{ $current->format('F Y') }}</strong>
        <a class="btn" href="{{ route('calendar.index', ['month' => $next]) }}" aria-label="Next month">Next</a>
        @unless ($isCurrentMonth)
            <a href="{{ route('calendar.index') }}">Back to this month</a>
        @endunless
    </div>
</div>

@php $soon = auth()->user()->upcomingEventsCount(); @endphp
<p role="status">
    @if ($soon > 0)
        <strong>{{ $soon }} {{ \Illuminate\Support\Str::plural('event', $soon) }} in the next 7 days</strong>
    @else
        No events in the next 7 days.
    @endif
</p>

<div class="card cal-wrap">
    <table class="cal">
        <caption class="sr-only">Events for {{ $current->format('F Y') }}</caption>
        <thead>
            <tr>
                @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $name)
                    <th scope="col">{{ $name }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($weeks as $week)
                <tr>
                    @foreach ($week as $day)
                        @if ($day)
                            @php $items = $events[$day->format('Y-m-d')] ?? collect(); @endphp
                            <td class="{{ $day->isToday() ? 'today' : '' }}">
                                <span class="day-num">{{ $day->day }}</span>
                                @foreach ($items as $event)
                                    <a class="cal-event" href="{{ route('announcements.show', $event) }}" title="{{ $event->title }}">{{ $event->title }}</a>
                                @endforeach
                            </td>
                        @else
                            <td class="empty"></td>
                        @endif
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Events in {{ $current->format('F Y') }}</h2>
    @if ($list->isEmpty())
        <p>No events this month.</p>
    @else
        <ul class="cal-list">
            @foreach ($list as $event)
                <li>
                    <strong>{{ $event->event_date->format('D, d M') }}</strong>
                    <a href="{{ route('announcements.show', $event) }}">{{ $event->title }}</a>
                    <small>({{ $event->category }})</small>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
