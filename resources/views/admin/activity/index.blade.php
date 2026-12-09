@extends('layouts.app')

@section('title', 'Activity Log - TeamBoard')

@section('content')
<h1>Activity <span class="hl">Log</span></h1>
<p><small>Recent actions across TeamBoard. The same entries are written to storage/logs/laravel.log.</small></p>

<div class="card" style="overflow-x:auto;">
    <table>
        <caption class="sr-only">Recent activity</caption>
        <thead>
            <tr>
                <th scope="col">When</th>
                <th scope="col">User</th>
                <th scope="col">Action</th>
                <th scope="col">Details</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $log->user->name ?? 'Guest' }}</td>
                    <td><span class="tag" style="margin:0;">{{ str_replace('.', ' ', $log->action) }}</span></td>
                    <td>{{ $log->details }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No activity yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $logs->links() }}
@endsection
