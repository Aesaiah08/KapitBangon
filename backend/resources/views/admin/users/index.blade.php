@extends('admin.layouts.app')
@section('title', 'User Accounts')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>CMS Users & Team Accounts</h2>
        <a href="{{ route('admin.users.create') }}" class="btn btn-red btn-sm">+ New User</a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="toolbar">
        <div class="search-box">
            <input type="text" name="search" class="form-control" placeholder="Search users by name, email..." value="{{ $search }}">
        </div>
        <button type="submit" class="btn btn-navy btn-sm">Search</button>
        @if($search)
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
    </form>

    <table class="data-table">
        <thead>
            <tr>
                <th>Name & Email</th>
                <th>Assigned Role</th>
                <th>Status</th>
                <th>Last Login</th>
                <th>Created</th>
                <th style="width: 130px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>
                    <strong>{{ $u->name }}</strong>
                    <div style="font-size: 11px; color: var(--muted);">{{ $u->email }}</div>
                </td>
                <td>
                    <span class="badge badge-blue">{{ $u->role?->label ?? 'None' }}</span>
                </td>
                <td>
                    @if($u->is_active)
                        <span class="badge badge-green">Active</span>
                    @else
                        <span class="badge badge-red">Deactivated</span>
                    @endif
                </td>
                <td>{{ $u->last_login_at ? $u->last_login_at->diffForHumans() : 'Never' }}</td>
                <td>{{ $u->created_at->format('M d, Y') }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-outline btn-sm">Edit</a>
                        @if($u->id !== auth()->id())
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ route('admin.users.destroy', $u) }}', '{{ addslashes($u->name) }}')">Delete</button>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination-wrap">
        {{ $users->links() }}
    </div>
</div>
@endsection
