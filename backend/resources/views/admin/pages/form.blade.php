@extends('admin.layouts.app')
@section('title', $page->exists ? 'Edit Page' : 'Create Page')

@section('content')
<div class="card" style="max-width: 900px;">
    <div class="card-header">
        <h2>{{ $page->exists ? 'Edit: '.$page->title : 'Create New Page' }}</h2>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-outline btn-sm">← Back to Pages</a>
    </div>

    <form id="cmsForm" method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" enctype="multipart/form-data">
        @csrf
        @if($page->exists)
            @method('PUT')
        @endif

        <div class="form-row">
            <div class="form-group">
                <label for="title">Page Title <span style="color:var(--red);">*</span></label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $page->title) }}" required placeholder="e.g. Volunteer Guide">
            </div>

            <div class="form-group">
                <label for="slug">URL Slug (leave empty to auto-generate)</label>
                <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $page->slug) }}" placeholder="e.g. volunteer-guide">
                <div class="hint">Alphanumeric lowercase and hyphens only.</div>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Short Summary / Meta Description</label>
            <textarea id="description" name="description" class="form-control" rows="2" style="min-height: 60px;" placeholder="Brief summary of this page for previews...">{{ old('description', $page->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Page Content (Rich Text) <span style="color:var(--red);">*</span></label>
            <div class="rich-editor">
                <div class="editor-toolbar">
                    <button type="button" onclick="formatDoc('bold')" title="Bold"><b>B</b></button>
                    <button type="button" onclick="formatDoc('italic')" title="Italic"><i>I</i></button>
                    <button type="button" onclick="formatDoc('underline')" title="Underline"><u>U</u></button>
                    <button type="button" onclick="formatDoc('formatBlock', 'h2')" title="Heading 2"><b>H2</b></button>
                    <button type="button" onclick="formatDoc('formatBlock', 'h3')" title="Heading 3"><b>H3</b></button>
                    <button type="button" onclick="formatDoc('insertUnorderedList')" title="Bullet List">• List</button>
                    <button type="button" onclick="formatDoc('insertOrderedList')" title="Numbered List">1. List</button>
                    <button type="button" onclick="formatDoc('formatBlock', 'blockquote')" title="Quote">“ Quote</button>
                    <button type="button" onclick="addLink()" title="Link">🔗 Link</button>
                    <button type="button" onclick="formatDoc('removeFormat')" title="Clear formatting">🧹 Clean</button>
                </div>
                <div class="editor-body" id="editorBody" contenteditable="true">{!! old('content', $page->content ?? '<p>Write your page content here...</p>') !!}</div>
            </div>
            <textarea name="content" id="hiddenContent" style="display:none;"></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="featured_image">Featured Image</label>
                <input type="file" id="featured_image" name="featured_image" class="form-control" accept="image/*" onchange="previewImg(this, 'previewImgTag')">
                <div class="hint">Accepted formats: JPG, PNG, WEBP, SVG (max 4MB).</div>
                @if($page->featured_image_url)
                    <div style="margin-top: 10px;">
                        <img id="previewImgTag" src="{{ $page->featured_image_url }}" alt="Featured image" class="img-preview">
                        <div class="form-check" style="margin-top: 6px;">
                            <input type="checkbox" id="remove_featured_image" name="remove_featured_image" value="1">
                            <label for="remove_featured_image">Remove current image</label>
                        </div>
                    </div>
                @else
                    <img id="previewImgTag" style="display:none;" class="img-preview">
                @endif
            </div>

            <div>
                <div class="form-group">
                    <label for="status">Publication Status <span style="color:var(--red);">*</span></label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="draft" {{ old('status', $page->status) === 'draft' ? 'selected' : '' }}>Draft (Admin only)</option>
                        <option value="published" {{ old('status', $page->status) === 'published' ? 'selected' : '' }}>Published (Live on site)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $page->sort_order ?? 0) }}" min="0">
                    <div class="hint">Lower numbers display first in navigation.</div>
                </div>
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:20px; border-top:1px solid var(--line); padding-top:18px;">
            <button type="submit" class="btn btn-red">{{ $page->exists ? 'Update Page' : 'Save & Publish Page' }}</button>
            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function formatDoc(cmd, val = null) {
        document.execCommand(cmd, false, val);
        document.getElementById('editorBody').focus();
    }
    function addLink() {
        const url = prompt('Enter link URL (https://...):');
        if (url) formatDoc('createLink', url);
    }
    function previewImg(input, targetId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById(targetId);
                img.src = e.target.result;
                img.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    function syncEditor() {
        document.getElementById('hiddenContent').value = document.getElementById('editorBody').innerHTML;
    }
    document.getElementById('editorBody').addEventListener('input', syncEditor);
    document.getElementById('cmsForm').addEventListener('submit', syncEditor);
    syncEditor();
</script>
@endpush
