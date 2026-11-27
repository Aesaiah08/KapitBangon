@extends('admin.layouts.app')
@section('title', 'Edit Gallery Photo')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-header">
        <h2>Edit Gallery Photo</h2>
        <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline btn-sm">← Back to Gallery</a>
    </div>

    <form method="POST" action="{{ route('admin.gallery.update', $item) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 18px; text-align: center; background: #eee; border-radius: 8px; padding: 10px;">
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" style="max-height: 240px; border-radius: 4px;">
        </div>

        <div class="form-group">
            <label for="image">Replace Image (optional)</label>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="title">Photo Title <span style="color:var(--red);">*</span></label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $item->title) }}" required>
            </div>

            <div class="form-group">
                <label for="category">Category <span style="color:var(--red);">*</span></label>
                <input type="text" id="category" name="category" class="form-control" value="{{ old('category', $item->category) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Caption / Description</label>
            <textarea id="description" name="description" class="form-control" rows="2">{{ old('description', $item->description) }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $item->sort_order) }}" min="0">
            </div>

            <div style="display:flex; align-items:center; padding-top:20px;">
                <div class="form-check">
                    <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $item->is_published) ? 'checked' : '' }}>
                    <label for="is_published"><strong>Visible on public gallery</strong></label>
                </div>
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:20px; border-top:1px solid var(--line); padding-top:18px;">
            <button type="submit" class="btn btn-red">Save Changes</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
