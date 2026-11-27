@extends('admin.layouts.app')
@section('title', 'Events')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Nonprofit Events & Activities</h2>
        <a href="{{ route('admin.events.create') }}" class="btn btn-red btn-sm">+ New Event</a>
    </div>

    <form method="GET" action="{{ route('admin.events.index') }}" class="toolbar">
        <div class="search-box">
            <input type="text" name="search" class="form-control" placeholder="Search events by title, location..." value="{{ $search }}">
        </div>
        <select name="status" class="form-control" style="width: 140px;" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <option value="upcoming" {{ $status === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <button type="submit" class="btn btn-navy btn-sm">Filter</button>
        @if($search || $status)
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
    </form>

    @if($events->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📅</div>
            <h3>No events found</h3>
            <p>Schedule an orientation, packing drive, or community workshop.</p>
            <a href="{{ route('admin.events.create') }}" class="btn btn-red btn-sm">+ Create Event</a>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Image</th>
                    <th>Event & Location</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                    <th>Visibility</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $e)
                <tr>
                    <td>
                        @if($e->cover_image_url)
                            <img src="{{ $e->cover_image_url }}" alt="{{ $e->title }}" style="width: 44px; height: 32px; object-fit: cover; border-radius: 4px; border: 1px solid var(--line);">
                        @else
                            <div style="width: 44px; height: 32px; background: #eee; border-radius: 4px; display: grid; place-items: center; color: #999; font-size: 11px;">none</div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $e->title }}</strong>
                        <div style="font-size: 11px; color: var(--muted);">📍 {{ $e->location }}</div>
                    </td>
                    <td>
                        <div>{{ $e->event_date->format('M d, Y · g:i A') }}</div>
                        @if($e->end_date)
                            <div style="font-size: 11px; color: var(--muted);">to {{ $e->end_date->format('g:i A') }}</div>
                        @endif
                    </td>
                    <td>
                        @if($e->event_status === 'upcoming')
                            <span class="badge badge-blue">Upcoming</span>
                        @elseif($e->event_status === 'completed')
                            <span class="badge badge-green">Completed</span>
                        @else
                            <span class="badge badge-red">Cancelled</span>
                        @endif
                    </td>
                    <td>
                        @if($e->is_published)
                            <span class="badge badge-green">Published</span>
                        @else
                            <span class="badge badge-yellow">Hidden</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.events.edit', $e) }}" class="btn btn-outline btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ route('admin.events.destroy', $e) }}', '{{ addslashes($e->title) }}')">Delete</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrap">
            {{ $events->links() }}
        </div>
    @endif
</div>
@endsection
