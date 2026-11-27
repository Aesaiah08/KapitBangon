@extends('admin.layouts.app')
@section('title', $article->exists ? 'Edit News Article' : 'Create News Article')

@section('content')
<div class="card" style="max-width: 900px;">
    <div class="card-header">
        <h2>{{ $article->exists ? 'Edit Article: '.$article->title : 'Write New Article' }}</h2>
        <a href="{{ route('admin.news.index') }}" class="btn btn-outline btn-sm">← Back to News</a>
    </div>

    <form id="cmsForm" method="POST" action="{{ $article->exists ? route('admin.news.update', $article) : route('admin.news.store') }}" enctype="multipart/form-data">
        @csrf
        @if($article->exists)
            @method('PUT')
        @endif

        <div class="form-row">
            <div class="form-group">
                <label for="title">Article Headline <span style="color:var(--red);">*</span></label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $article->title) }}" required placeholder="e.g. Relief Operations Reach 500 Families">
            </div>

            <div class="form-group">
                <label for="slug">URL Slug (leave empty to auto-generate)</label>
                <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $article->slug) }}" placeholder="e.g. relief-operations-reach-500-families">
            </div>
        </div>

        <div class="form-group">
            <label for="description">Summary / Excerpt</label>
            <textarea id="description" name="description" class="form-control" rows="2" style="min-height: 60px;" placeholder="Short excerpt displayed on news cards and search previews...">{{ old('description', $article->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Story Body (Rich Text) <span style="color:var(--red);">*</span></label>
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
                <div class="editor-body" id="editorBody" contenteditable="true">{!! old('content', $article->content ?? '<p>Write your news update here...</p>') !!}</div>
            </div>
            <textarea name="content" id="hiddenContent" style="display:none;"></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="featured_image">Cover Image</label>
                <input type="file" id="featured_image" name="featured_image" class="form-control" accept="image/*" onchange="previewImg(this, 'previewImgTag')">
                <div class="hint">Accepted formats: JPG, PNG, WEBP (max 4MB).</div>
                @if($article->featured_image_url)
                    <div style="margin-top: 10px;">
                        <img id="previewImgTag" src="{{ $article->featured_image_url }}" alt="Cover image" class="img-preview">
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
                        <option value="draft" {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $article->status) === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="published_at">Publication Date</label>
                    <input type="date" id="published_at" name="published_at" class="form-control" value="{{ old('published_at', $article->published_at ? $article->published_at->format('Y-m-d') : date('Y-m-d')) }}">
                    <div class="hint">Visitors only see articles whose date has arrived.</div>
                </div>
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:20px; border-top:1px solid var(--line); padding-top:18px;">
            <button type="submit" class="btn btn-red">{{ $article->exists ? 'Update Article' : 'Publish Article' }}</button>
            <a href="{{ route('admin.news.index') }}" class="btn btn-outline">Cancel</a>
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
