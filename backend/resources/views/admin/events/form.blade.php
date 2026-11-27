@extends('admin.layouts.app')
@section('title', $event->exists ? 'Edit Event' : 'Create Event')

@section('content')
<div class="card" style="max-width: 900px;">
    <div class="card-header">
        <h2>{{ $event->exists ? 'Edit Event: '.$event->title : 'Schedule New Event' }}</h2>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline btn-sm">← Back to Events</a>
    </div>

    <form id="cmsForm" method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" enctype="multipart/form-data">
        @csrf
        @if($event->exists)
            @method('PUT')
        @endif

        <div class="form-row">
            <div class="form-group">
                <label for="title">Event Title <span style="color:var(--red);">*</span></label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $event->title) }}" required placeholder="e.g. Community Disaster Preparedness Workshop">
            </div>

            <div class="form-group">
                <label for="location">Location / Venue <span style="color:var(--red);">*</span></label>
                <input type="text" id="location" name="location" class="form-control" value="{{ old('location', $event->location) }}" required placeholder="e.g. Quezon City Hub / Online">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="event_date">Start Date & Time <span style="color:var(--red);">*</span></label>
                <input type="datetime-local" id="event_date" name="event_date" class="form-control" value="{{ old('event_date', $event->event_date ? $event->event_date->format('Y-m-d\TH:i') : '') }}" required>
            </div>

            <div class="form-group">
                <label for="end_date">End Date & Time (Optional)</label>
                <input type="datetime-local" id="end_date" name="end_date" class="form-control" value="{{ old('end_date', $event->end_date ? $event->end_date->format('Y-m-d\TH:i') : '') }}">
            </div>
        </div>

        <div class="form-group">
            <label>Event Description <span style="color:var(--red);">*</span></label>
            <div class="rich-editor">
                <div class="editor-toolbar">
                    <button type="button" onclick="formatDoc('bold')" title="Bold"><b>B</b></button>
                    <button type="button" onclick="formatDoc('italic')" title="Italic"><i>I</i></button>
                    <button type="button" onclick="formatDoc('formatBlock', 'h3')" title="Heading"><b>H3</b></button>
                    <button type="button" onclick="formatDoc('insertUnorderedList')" title="Bullet List">• List</button>
                    <button type="button" onclick="addLink()" title="Link">🔗 Link</button>
                </div>
                <div class="editor-body" id="editorBody" contenteditable="true">{!! old('description', $event->description ?? '<p>Describe the event schedule, what to bring, and volunteer instructions...</p>') !!}</div>
            </div>
            <textarea name="description" id="hiddenContent" style="display:none;"></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="cover_image">Cover Image</label>
                <input type="file" id="cover_image" name="cover_image" class="form-control" accept="image/*" onchange="previewImg(this, 'previewImgTag')">
                <div class="hint">Accepted formats: JPG, PNG, WEBP (max 4MB).</div>
                @if($event->cover_image_url)
                    <div style="margin-top: 10px;">
                        <img id="previewImgTag" src="{{ $event->cover_image_url }}" alt="Cover image" class="img-preview">
                        <div class="form-check" style="margin-top: 6px;">
                            <input type="checkbox" id="remove_cover_image" name="remove_cover_image" value="1">
                            <label for="remove_cover_image">Remove current image</label>
                        </div>
                    </div>
                @else
                    <img id="previewImgTag" style="display:none;" class="img-preview">
                @endif
            </div>

            <div>
                <div class="form-group">
                    <label for="event_status">Event Status <span style="color:var(--red);">*</span></label>
                    <select id="event_status" name="event_status" class="form-control" required>
                        <option value="upcoming" {{ old('event_status', $event->event_status) === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="completed" {{ old('event_status', $event->event_status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('event_status', $event->event_status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="form-check" style="margin-top: 26px;">
                    <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $event->is_published) ? 'checked' : '' }}>
                    <label for="is_published"><strong>Visible on public website</strong></label>
                </div>
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:20px; border-top:1px solid var(--line); padding-top:18px;">
            <button type="submit" class="btn btn-red">{{ $event->exists ? 'Update Event' : 'Save Event' }}</button>
            <a href="{{ route('admin.events.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function formatDoc(cmd, val = null) { document.execCommand(cmd, false, val); document.getElementById('editorBody').focus(); }
    function addLink() { const url = prompt('Enter link URL:'); if (url) formatDoc('createLink', url); }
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
