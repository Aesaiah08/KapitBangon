@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Pages</div>
        <div class="stat-value">{{ $counts['published_pages'] }}</div>
        <div class="stat-sub">{{ $counts['total_pages'] }} total ({{ $counts['total_pages'] - $counts['published_pages'] }} drafts)</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">News Articles</div>
        <div class="stat-value">{{ $counts['published_news'] }}</div>
        <div class="stat-sub">{{ $counts['total_news'] }} total</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Events</div>
        <div class="stat-value">{{ $counts['upcoming_events'] }}</div>
        <div class="stat-sub">upcoming · {{ $counts['total_events'] }} total</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Programs</div>
        <div class="stat-value">{{ $counts['active_programs'] }}</div>
        <div class="stat-sub">active · {{ $counts['total_programs'] }} total</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Gallery Photos</div>
        <div class="stat-value">{{ $counts['gallery_items'] }}</div>
        <div class="stat-sub">published</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">CMS Users</div>
        <div class="stat-value">{{ $counts['total_users'] }}</div>
        <div class="stat-sub">administrators &amp; editors</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Recent Updates</h2>
    </div>
    @if($recentUpdates->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📝</div>
            <h3>No content yet</h3>
            <p>Start creating pages, news, events, or programs.</p>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr><th>Type</th><th>Title</th><th>Status</th><th>Updated</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($recentUpdates as $item)
                <tr>
                    <td><span class="badge badge-blue">{{ $item['type'] }}</span></td>
                    <td>{{ Str::limit($item['title'], 50) }}</td>
                    <td>
                        @if($item['status'] === 'published' || $item['status'] === 'active' || $item['status'] === 'upcoming')
                            <span class="badge badge-green">{{ $item['status'] }}</span>
                        @elseif($item['status'] === 'draft')
                            <span class="badge badge-yellow">{{ $item['status'] }}</span>
                        @else
                            <span class="badge badge-gray">{{ $item['status'] }}</span>
                        @endif
                    </td>
                    <td>{{ $item['updated_at']->diffForHumans() }}</td>
                    <td><a href="{{ $item['url'] }}" class="btn btn-outline btn-sm">Edit</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="stats-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
    @if(auth()->user()->hasPermission('pages.manage'))
    <a href="{{ route('admin.pages.create') }}" class="stat-card" style="text-decoration:none; border-left:3px solid var(--red);">
        <div class="stat-label">Quick Action</div>
        <div style="font-size:15px; font-weight:700; color:var(--navy);">+ Create New Page</div>
    </a>
    @endif
    @if(auth()->user()->hasPermission('news.manage'))
    <a href="{{ route('admin.news.create') }}" class="stat-card" style="text-decoration:none; border-left:3px solid var(--gold);">
        <div class="stat-label">Quick Action</div>
        <div style="font-size:15px; font-weight:700; color:var(--navy);">+ Publish News Article</div>
    </a>
    @endif
    @if(auth()->user()->hasPermission('events.manage'))
    <a href="{{ route('admin.events.create') }}" class="stat-card" style="text-decoration:none; border-left:3px solid var(--navy);">
        <div class="stat-label">Quick Action</div>
        <div style="font-size:15px; font-weight:700; color:var(--navy);">+ Add Event</div>
    </a>
    @endif
    @if(auth()->user()->hasPermission('gallery.manage'))
    <a href="{{ route('admin.gallery.create') }}" class="stat-card" style="text-decoration:none; border-left:3px solid #22c55e;">
        <div class="stat-label">Quick Action</div>
        <div style="font-size:15px; font-weight:700; color:var(--navy);">+ Upload Photos</div>
    </a>
    @endif
</div>
@endsection
