@extends('admin.layouts.app')
@section('title', 'News & Announcements')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>News & Organizational Updates</h2>
        <a href="{{ route('admin.news.create') }}" class="btn btn-red btn-sm">+ New Article</a>
    </div>

    <form method="GET" action="{{ route('admin.news.index') }}" class="toolbar">
        <div class="search-box">
            <input type="text" name="search" class="form-control" placeholder="Search news by title, slug, content..." value="{{ $search }}">
        </div>
        <select name="status" class="form-control" style="width: 140px;" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Published</option>
            <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
        </select>
        <button type="submit" class="btn btn-navy btn-sm">Filter</button>
        @if($search || $status)
            <a href="{{ route('admin.news.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
    </form>

    @if($articles->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📰</div>
            <h3>No articles found</h3>
            <p>Publish an announcement or organizational story to share with supporters.</p>
            <a href="{{ route('admin.news.create') }}" class="btn btn-red btn-sm">+ Create Article</a>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Image</th>
                    <th>Headline & Slug</th>
                    <th>Status</th>
                    <th>Published At</th>
                    <th>Author</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $a)
                <tr>
                    <td>
                        @if($a->featured_image_url)
                            <img src="{{ $a->featured_image_url }}" alt="{{ $a->title }}" style="width: 44px; height: 32px; object-fit: cover; border-radius: 4px; border: 1px solid var(--line);">
                        @else
                            <div style="width: 44px; height: 32px; background: #eee; border-radius: 4px; display: grid; place-items: center; color: #999; font-size: 11px;">none</div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $a->title }}</strong>
                        <div style="font-size: 11px; color: var(--muted);">/news/{{ $a->slug }}</div>
                    </td>
                    <td>
                        @if($a->status === 'published')
                            <span class="badge badge-green">Published</span>
                        @else
                            <span class="badge badge-yellow">Draft</span>
                        @endif
                    </td>
                    <td>{{ $a->published_at ? $a->published_at->format('M d, Y') : 'Unscheduled' }}</td>
                    <td>{{ $a->author?->name ?? 'System' }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.news.edit', $a) }}" class="btn btn-outline btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ route('admin.news.destroy', $a) }}', '{{ addslashes($a->title) }}')">Delete</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrap">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
