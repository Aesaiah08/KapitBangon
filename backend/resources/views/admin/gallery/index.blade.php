@extends('admin.layouts.app')
@section('title', 'Photo Gallery')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Organizational Photo Gallery</h2>
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-red btn-sm">+ Upload Photos</a>
    </div>

    <form method="GET" action="{{ route('admin.gallery.index') }}" class="toolbar">
        <div class="search-box">
            <input type="text" name="search" class="form-control" placeholder="Search gallery by title, category..." value="{{ $search }}">
        </div>
        <select name="category" class="form-control" style="width: 160px;" onchange="this.form.submit()">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-navy btn-sm">Filter</button>
        @if($search || $category)
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
    </form>

    @if($items->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🖼️</div>
            <h3>No photos in gallery</h3>
            <p>Upload photos from relief drives, volunteer activities, or community assemblies.</p>
            <a href="{{ route('admin.gallery.create') }}" class="btn btn-red btn-sm">+ Upload Photos</a>
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 18px; margin-top: 14px;">
            @foreach($items as $item)
            <div style="background: #fff; border: 1px solid var(--line); border-radius: 8px; overflow: hidden; display: flex; flex-direction: column;">
                <div style="height: 150px; background: #eee; overflow: hidden;">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="padding: 12px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <span class="badge badge-blue" style="font-size: 9px;">{{ $item->category }}</span>
                        @if(! $item->is_published)
                            <span class="badge badge-yellow" style="font-size: 9px;">Hidden</span>
                        @endif
                        <strong style="display: block; font-size: 13px; margin-top: 6px;">{{ $item->title }}</strong>
                        @if($item->description)
                            <p style="font-size: 11px; color: var(--muted); margin-top: 4px;">{{ Str::limit($item->description, 60) }}</p>
                        @endif
                    </div>
                    <div style="display: flex; gap: 6px; margin-top: 12px; border-top: 1px solid #f5ead8; padding-top: 8px;">
                        <a href="{{ route('admin.gallery.edit', $item) }}" class="btn btn-outline btn-sm" style="flex: 1; justify-content: center;">Edit</a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ route('admin.gallery.destroy', $item) }}', '{{ addslashes($item->title) }}')">Delete</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="pagination-wrap">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection
