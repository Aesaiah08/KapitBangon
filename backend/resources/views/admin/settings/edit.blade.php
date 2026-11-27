@extends('admin.layouts.app')
@section('title', 'Website Settings')

@section('content')
<div class="card" style="max-width: 900px;">
    <div class="card-header">
        <h2>General Website Settings</h2>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="border-bottom: 2px solid var(--line); padding-bottom: 12px; margin-bottom: 20px;">
            <h3 style="font-size: 14px; color: var(--navy); text-transform: uppercase; letter-spacing: 1px;">Organization Branding</h3>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="organization_name">Organization Name <span style="color:var(--red);">*</span></label>
                <input type="text" id="organization_name" name="organization_name" class="form-control" value="{{ old('organization_name', $settings['organization_name'] ?? 'KapItBangon') }}" required>
            </div>

            <div class="form-group">
                <label for="tagline">Tagline</label>
                <input type="text" id="tagline" name="tagline" class="form-control" value="{{ old('tagline', $settings['tagline'] ?? 'Hold on. Rise together.') }}">
            </div>
        </div>

        <div class="form-group">
            <label for="logo">Organization Logo</label>
            <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
            <div class="hint">Recommended: Transparent PNG or SVG. If omitted, the default emblem (✿ KapItBangon) is displayed.</div>
            @if(!empty($settings['logo_url']))
                <div style="margin-top: 10px;">
                    <img src="{{ $settings['logo_url'] }}" alt="Logo" class="img-preview" style="max-height: 80px;">
                    <div class="form-check" style="margin-top: 6px;">
                        <input type="checkbox" id="remove_logo" name="remove_logo" value="1">
                        <label for="remove_logo">Remove custom logo</label>
                    </div>
                </div>
            @endif
        </div>

        <div style="border-bottom: 2px solid var(--line); padding-bottom: 12px; margin: 28px 0 20px;">
            <h3 style="font-size: 14px; color: var(--navy); text-transform: uppercase; letter-spacing: 1px;">Contact Section & Recipient</h3>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="contact_label">Kicker Label</label>
                <input type="text" id="contact_label" name="contact_label" class="form-control" value="{{ old('contact_label', $settings['contact_label'] ?? 'SAY HELLO') }}">
            </div>

            <div class="form-group">
                <label for="contact_title">Heading Title</label>
                <input type="text" id="contact_title" name="contact_title" class="form-control" value="{{ old('contact_title', $settings['contact_title'] ?? "Let's talk.") }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="contact_accent">Accent Word (Red)</label>
                <input type="text" id="contact_accent" name="contact_accent" class="form-control" value="{{ old('contact_accent', $settings['contact_accent'] ?? 'Write to us.') }}">
            </div>

            <div class="form-group">
                <label for="contact_email">Public & Delivery Email <span style="color:var(--red);">*</span></label>
                <input type="email" id="contact_email" name="contact_email" class="form-control" value="{{ old('contact_email', $settings['contact_email'] ?? 'mariondatu81@gmail.com') }}" required>
                <div class="hint">Messages submitted through the contact form are dispatched here.</div>
            </div>
        </div>

        <div class="form-group">
            <label for="contact_text">Contact Section Description</label>
            <textarea id="contact_text" name="contact_text" class="form-control" rows="2">{{ old('contact_text', $settings['contact_text'] ?? '') }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="contact_phone">Contact Phone Number</label>
                <input type="text" id="contact_phone" name="contact_phone" class="form-control" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}">
            </div>

            <div class="form-group">
                <label for="physical_address">Physical Address / Headquarters</label>
                <input type="text" id="physical_address" name="physical_address" class="form-control" value="{{ old('physical_address', $settings['physical_address'] ?? '') }}">
            </div>
        </div>

        <div style="border-bottom: 2px solid var(--line); padding-bottom: 12px; margin: 28px 0 20px;">
            <h3 style="font-size: 14px; color: var(--navy); text-transform: uppercase; letter-spacing: 1px;">Social Media & Footer</h3>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="social_fb">Facebook Page URL</label>
                <input type="url" id="social_fb" name="social_links[facebook]" class="form-control" value="{{ old('social_links.facebook', $settings['social_links']['facebook'] ?? '') }}" placeholder="https://facebook.com/...">
            </div>

            <div class="form-group">
                <label for="social_ig">Instagram URL</label>
                <input type="url" id="social_ig" name="social_links[instagram]" class="form-control" value="{{ old('social_links.instagram', $settings['social_links']['instagram'] ?? '') }}" placeholder="https://instagram.com/...">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="social_x">X / Twitter URL</label>
                <input type="url" id="social_x" name="social_links[x]" class="form-control" value="{{ old('social_links.x', $settings['social_links']['x'] ?? '') }}">
            </div>

            <div class="form-group">
                <label for="social_yt">YouTube URL</label>
                <input type="url" id="social_yt" name="social_links[youtube]" class="form-control" value="{{ old('social_links.youtube', $settings['social_links']['youtube'] ?? '') }}">
            </div>
        </div>

        <div class="form-group">
            <label for="footer_text">Footer Copyright & Attribution</label>
            <textarea id="footer_text" name="footer_text" class="form-control" rows="2">{{ old('footer_text', $settings['footer_text'] ?? '') }}</textarea>
        </div>

        <div style="display:flex; gap:12px; margin-top:24px; border-top:1px solid var(--line); padding-top:18px;">
            <button type="submit" class="btn btn-red">Save All Settings</button>
        </div>
    </form>
</div>
@endsection
