@extends('admin.layouts.app')
@section('title', $program->exists ? 'Edit Program' : 'Create Program')

@section('content')
<div class="card" style="max-width: 900px;">
    <div class="card-header">
        <h2>{{ $program->exists ? 'Edit Program: '.$program->title : 'New Program / Project' }}</h2>
        <a href="{{ route('admin.programs.index') }}" class="btn btn-outline btn-sm">← Back to Programs</a>
    </div>

    <form id="cmsForm" method="POST" action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}" enctype="multipart/form-data">
        @csrf
        @if($program->exists)
            @method('PUT')
        @endif

        <div class="form-row">
            <div class="form-group">
                <label for="title">Program Title <span style="color:var(--red);">*</span></label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $program->title) }}" required placeholder="e.g. Agapay Emergency Relief">
            </div>

            <div class="form-group">
                <label for="program_status">Program Status <span style="color:var(--red);">*</span></label>
                <select id="program_status" name="program_status" class="form-control" required>
                    <option value="active" {{ old('program_status', $program->program_status) === 'active' ? 'selected' : '' }}>Active (Currently running)</option>
                    <option value="planned" {{ old('program_status', $program->program_status) === 'planned' ? 'selected' : '' }}>Planned (Future project)</option>
                    <option value="completed" {{ old('program_status', $program->program_status) === 'completed' ? 'selected' : '' }}>Completed (Accomplished)</option>
                    <option value="paused" {{ old('program_status', $program->program_status) === 'paused' ? 'selected' : '' }}>Paused (Temporarily on hold)</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Program Overview & Description <span style="color:var(--red);">*</span></label>
            <div class="rich-editor">
                <div class="editor-toolbar">
                    <button type="button" onclick="formatDoc('bold')" title="Bold"><b>B</b></button>
                    <button type="button" onclick="formatDoc('italic')" title="Italic"><i>I</i></button>
                    <button type="button" onclick="formatDoc('formatBlock', 'h3')" title="Heading"><b>H3</b></button>
                    <button type="button" onclick="formatDoc('insertUnorderedList')" title="Bullet List">• List</button>
                </div>
                <div class="editor-body" id="editorBody" contenteditable="true">{!! old('description', $program->description ?? '<p>Describe who this program supports and how it works...</p>') !!}</div>
            </div>
            <textarea name="description" id="hiddenContent" style="display:none;"></textarea>
        </div>

        <div class="form-group">
            <label for="objectives">Key Objectives & Goals <span style="color:var(--red);">*</span></label>
            <textarea id="objectives" name="objectives" class="form-control" rows="4" required placeholder="Enter objectives, one per line:&#10;• Mobilize 1,000 hygiene kits&#10;• Partner with 15 coastal barangays&#10;• Provide transparent tracking">{{ old('objectives', $program->objectives) }}</textarea>
            <div class="hint">Enter one objective per line. These render cleanly as goal bullet points on the website.</div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="featured_image">Cover / Banner Image</label>
                <input type="file" id="featured_image" name="featured_image" class="form-control" accept="image/*" onchange="previewImg(this, 'previewImgTag')">
                <div class="hint">Accepted formats: JPG, PNG, WEBP (max 4MB).</div>
                @if($program->featured_image_url)
                    <div style="margin-top: 10px;">
                        <img id="previewImgTag" src="{{ $program->featured_image_url }}" alt="Featured image" class="img-preview">
                        <div class="form-check" style="margin-top: 6px;">
                            <input type="checkbox" id="remove_featured_image" name="remove_featured_image" value="1">
                            <label for="remove_featured_image">Remove current image</label>
                        </div>
                    </div>
                @else
                    <img id="previewImgTag" style="display:none;" class="img-preview">
                @endif
            </div>

            <div style="display:flex; align-items:center; padding-top:20px;">
                <div class="form-check">
                    <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $program->is_published) ? 'checked' : '' }}>
                    <label for="is_published"><strong>Visible on public website</strong></label>
                </div>
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:20px; border-top:1px solid var(--line); padding-top:18px;">
            <button type="submit" class="btn btn-red">{{ $program->exists ? 'Update Program' : 'Save Program' }}</button>
            <a href="{{ route('admin.programs.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function formatDoc(cmd, val = null) { document.execCommand(cmd, false, val); document.getElementById('editorBody').focus(); }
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
