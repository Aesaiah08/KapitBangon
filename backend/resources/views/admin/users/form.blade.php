@extends('admin.layouts.app')
@section('title', $user->exists ? 'Edit User' : 'Create User')

@section('content')
<div class="card" style="max-width: 650px;">
    <div class="card-header">
        <h2>{{ $user->exists ? 'Edit User: '.$user->name : 'Create New User Account' }}</h2>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">← Back to Users</a>
    </div>

    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if($user->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="name">Full Name <span style="color:var(--red);">*</span></label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address <span style="color:var(--red);">*</span></label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="form-group">
            <label for="role_id">Role <span style="color:var(--red);">*</span></label>
            <select id="role_id" name="role_id" class="form-control" required>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                        {{ $role->label }} ({{ $role->description }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="password">{{ $user->exists ? 'New Password (leave blank to keep current)' : 'Password' }} {{ $user->exists ? '' : '*' }}</label>
                <input type="password" id="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }} minlength="8">
                <div class="hint">Minimum 8 characters.</div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
            </div>
        </div>

        <div class="form-check" style="margin-top: 10px;">
            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
            <label for="is_active"><strong>Account is active (can sign in)</strong></label>
        </div>

        <div style="display:flex; gap:12px; margin-top:24px; border-top:1px solid var(--line); padding-top:18px;">
            <button type="submit" class="btn btn-red">{{ $user->exists ? 'Update User' : 'Create User' }}</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
