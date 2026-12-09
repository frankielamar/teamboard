@extends('layouts.app')

@section('title', 'Manage Staff - TeamBoard')

@section('content')
<h1>Manage <span class="hl">Staff</span></h1>
<p><a class="btn" href="{{ route('admin.staff.create') }}"><i data-lucide="user-plus"></i> Add staff member</a></p>

<div class="card" style="overflow-x:auto;">
    <table>
        <caption class="sr-only">All staff accounts</caption>
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Department</th>
                <th scope="col">Role</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($staff as $member)
                <tr>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->department }}</td>
                    <td><span class="tag" style="margin:0;">{{ $member->role }}</span></td>
                    <td class="actions">
                        <a href="{{ route('admin.staff.edit', $member) }}">Edit</a>
                        @if ($member->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.staff.destroy', $member) }}" onsubmit="return confirm('Delete this staff member?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-link">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $staff->links() }}
@endsection
