@extends('admin.layouts.app')
@section('title', 'Pages')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Website Pages</h2>
        <a href="{{ route('admin.pages.create') }}" class="btn btn-red btn-sm">+ New Page</a>
    </div>

    <form method="GET" action="{{ route('admin.pages.index') }}" class="toolbar">
        <div class="search-box">
            <input type="text" name="search" class="form-control" placeholder="Search pages by title, slug, content..." value="{{ $search }}">
        </div>
        <select name="status" class="form-control" style="width: 140px;" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Published</option>
            <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
        </select>
        <button type="submit" class="btn btn-navy btn-sm">Filter</button>
        @if($search || $status)
            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
    </form>

    @if($pages->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📄</div>
            <h3>No pages found</h3>
            <p>Create your first custom page to display on the nonprofit website.</p>
            <a href="{{ route('admin.pages.create') }}" class="btn btn-red btn-sm">+ Create Page</a>
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Image</th>
                    <th>Title & Slug</th>
                    <th>Status</th>
                    <th>Sort Order</th>
                    <th>Author</th>
                    <th>Updated</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pages as $p)
                <tr>
                    <td>
                        @if($p->featured_image_url)
                            <img src="{{ $p->featured_image_url }}" alt="{{ $p->title }}" style="width: 44px; height: 32px; object-fit: cover; border-radius: 4px; border: 1px solid var(--line);">
                        @else
                            <div style="width: 44px; height: 32px; background: #eee; border-radius: 4px; display: grid; place-items: center; color: #999; font-size: 11px;">none</div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $p->title }}</strong>
                        <div style="font-size: 11px; color: var(--muted);">/pages/{{ $p->slug }}</div>
                    </td>
                    <td>
                        @if($p->status === 'published')
                            <span class="badge badge-green">Published</span>
                        @else
                            <span class="badge badge-yellow">Draft</span>
                        @endif
                    </td>
                    <td>{{ $p->sort_order }}</td>
                    <td>{{ $p->author?->name ?? 'System' }}</td>
                    <td>{{ $p->updated_at->format('M d, Y') }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.pages.edit', $p) }}" class="btn btn-outline btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ route('admin.pages.destroy', $p) }}', '{{ addslashes($p->title) }}')">Delete</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrap">
            {{ $pages->links() }}
        </div>
    @endif
</div>
@endsection
