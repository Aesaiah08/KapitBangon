@extends('admin.layouts.app')
@section('title', 'Upload Gallery Photos')

@section('content')
<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h2>Upload Photos to Gallery</h2>
        <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline btn-sm">← Back to Gallery</a>
    </div>

    <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="images">Select Photos <span style="color:var(--red);">*</span></label>
            <input type="file" id="images" name="images[]" class="form-control" accept="image/*" multiple required>
            <div class="hint">Select 1 or multiple photos (JPG, PNG, WEBP, SVG up to 5MB each).</div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category">Category <span style="color:var(--red);">*</span></label>
                <input type="text" id="category" name="category" class="form-control" list="categoryList" value="{{ old('category', 'Community') }}" required placeholder="e.g. Relief Operations, Youth, Volunteers">
                <datalist id="categoryList">
                    <option value="Community">
                    <option value="Relief Operations">
                    <option value="Volunteers">
                    <option value="Preparedness">
                    <option value="Workshops">
                </datalist>
            </div>

            <div class="form-group">
                <label for="title">Batch / Photo Title (Optional)</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" placeholder="Leave blank to use original photo filenames">
            </div>
        </div>

        <div class="form-group">
            <label for="description">Caption / Description</label>
            <textarea id="description" name="description" class="form-control" rows="2" style="min-height: 60px;" placeholder="Optional context or caption...">{{ old('description') }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0">
            </div>

            <div style="display:flex; align-items:center; padding-top:20px;">
                <div class="form-check">
                    <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }}>
                    <label for="is_published"><strong>Publish to public gallery immediately</strong></label>
                </div>
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:20px; border-top:1px solid var(--line); padding-top:18px;">
            <button type="submit" class="btn btn-red">Upload Photos</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
