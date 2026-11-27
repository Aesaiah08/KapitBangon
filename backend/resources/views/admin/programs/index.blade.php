@extends('admin.layouts.app')
@section('title', 'Programs & Projects')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Nonprofit Programs & Projects</h2>
        <a href="{{ route('admin.programs.create') }}" class="btn btn-red btn-sm">+ New Program</a>
    </div>

    <form method="GET" action="{{ route('admin.programs.index') }}" class="toolbar">
        <div class="search-box">
            <input type="text" name="search" class="form-control" placeholder="Search programs by title, objectives..." value="{{ $search }}">
        </div>
        <select name="status" class="form-control" style="width: 140px;" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
            <option value="planned" {{ $status === 'planned' ? 'selected' : '' }}>Planned</option>
            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="paused" {{ $status === 'paused' ? 'selected' : '' }}>Paused</option>
        </select>
        <button type="submit" class="btn btn-navy btn-sm">Filter</button>
        @if($search || $status)
            <a href="{{ route('admin.programs.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
    </form>

    @if($programs->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🎯</div>
            <h3>No programs found</h3>
            <p>Add organizational initiatives, relief tracks, or educational campaigns.</p>
            <a href="{{ route('admin.programs.create') }}" class="btn btn-red btn-sm">+ Create Program</a>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Image</th>
                    <th>Program Title</th>
                    <th>Status</th>
                    <th>Visibility</th>
                    <th>Updated</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($programs as $pr)
                <tr>
                    <td>
                        @if($pr->featured_image_url)
                            <img src="{{ $pr->featured_image_url }}" alt="{{ $pr->title }}" style="width: 44px; height: 32px; object-fit: cover; border-radius: 4px; border: 1px solid var(--line);">
                        @else
                            <div style="width: 44px; height: 32px; background: #eee; border-radius: 4px; display: grid; place-items: center; color: #999; font-size: 11px;">none</div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $pr->title }}</strong>
                        <div style="font-size: 11px; color: var(--muted);">{{ Str::limit($pr->description, 70) }}</div>
                    </td>
                    <td>
                        @if($pr->program_status === 'active')
                            <span class="badge badge-green">Active</span>
                        @elseif($pr->program_status === 'planned')
                            <span class="badge badge-blue">Planned</span>
                        @elseif($pr->program_status === 'completed')
                            <span class="badge badge-gray">Completed</span>
                        @else
                            <span class="badge badge-yellow">Paused</span>
                        @endif
                    </td>
                    <td>
                        @if($pr->is_published)
                            <span class="badge badge-green">Published</span>
                        @else
                            <span class="badge badge-yellow">Hidden</span>
                        @endif
                    </td>
                    <td>{{ $pr->updated_at->format('M d, Y') }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.programs.edit', $pr) }}" class="btn btn-outline btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ route('admin.programs.destroy', $pr) }}', '{{ addslashes($pr->title) }}')">Delete</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrap">
            {{ $programs->links() }}
        </div>
    @endif
</div>
@endsection
