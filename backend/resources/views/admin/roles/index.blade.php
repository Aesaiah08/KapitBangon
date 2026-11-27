@extends('admin.layouts.app')
@section('title', 'Roles & Permissions')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Role-Based Access Control (RBAC)</h2>
    </div>
    <p style="color: var(--muted); font-size: 13px; margin-bottom: 20px;">
        Control which CMS capabilities are assigned to each user role. <strong>Super Administrator</strong> inherently possesses all permissions.
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
        @foreach($roles as $role)
        <div style="border: 1px solid var(--line); border-radius: 8px; padding: 20px; background: #fff;">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 6px;">
                <h3 style="font-size: 16px; color: var(--navy);">{{ $role->label }}</h3>
                <span class="badge badge-blue">{{ $role->name }}</span>
            </div>
            <p style="font-size: 12px; color: var(--muted); margin-bottom: 16px;">{{ $role->description }}</p>

            @if($role->name === \App\Models\Role::SUPER_ADMIN)
                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 12px; font-size: 12px; color: #166534;">
                    ✓ Super Administrator has permanent, unrestricted access to every CMS feature and setting.
                </div>
            @else
                <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                    @csrf
                    @method('PUT')

                    <div style="display: flex; flex-direction: column; gap: 8px; max-height: 280px; overflow-y: auto; padding-right: 6px; margin-bottom: 16px;">
                        @php
                            $rolePermIds = $role->permissions->pluck('id')->all();
                        @endphp
                        @foreach($permissions as $perm)
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 12px; cursor: pointer;">
                                <input type="checkbox" name="permission_ids[]" value="{{ $perm->id }}" {{ in_array($perm->id, $rolePermIds, true) ? 'checked' : '' }} style="accent-color: var(--red);">
                                <span>{{ $perm->label }} <small style="color:var(--muted);">({{ $perm->module }})</small></span>
                            </label>
                        @endforeach
                    </div>

                    <button type="submit" class="btn btn-navy btn-sm" style="width: 100%; justify-content: center;">Save Permissions</button>
                </form>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endsection
