@extends('layouts.app')

@section('title', 'Staff Directory - TeamBoard')

@section('content')
<h1>Staff Directory</h1>

<form method="GET" action="{{ route('staff.index') }}" class="card">
    <label for="search">Search by name, department or position</label>
    <input type="text" id="search" name="search" value="{{ $search }}">
    <button type="submit">Search</button>
</form>

<div class="card" style="overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse;">
        <caption style="text-align:left; font-weight:bold; padding-bottom:8px;">Company staff</caption>
        <thead>
            <tr>
                <th scope="col" style="text-align:left;">Name</th>
                <th scope="col" style="text-align:left;">Department</th>
                <th scope="col" style="text-align:left;">Position</th>
                <th scope="col" style="text-align:left;">Email</th>
                <th scope="col" style="text-align:left;">Phone</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($staff as $member)
                <tr>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->department }}</td>
                    <td>{{ $member->position }}</td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->phone }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No staff found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $staff->links() }}
@endsection
