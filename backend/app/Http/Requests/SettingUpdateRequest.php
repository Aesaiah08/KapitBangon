<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'organization_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'contact_label' => ['nullable', 'string', 'max:60'],
            'contact_title' => ['nullable', 'string', 'max:120'],
            'contact_accent' => ['nullable', 'string', 'max:120'],
            'contact_text' => ['nullable', 'string', 'max:600'],
            'contact_email' => ['required', 'email', 'max:120'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'physical_address' => ['nullable', 'string', 'max:255'],
            'social_links' => ['nullable', 'array'],
            'social_links.facebook' => ['nullable', 'url', 'max:255'],
            'social_links.instagram' => ['nullable', 'url', 'max:255'],
            'social_links.x' => ['nullable', 'url', 'max:255'],
            'social_links.youtube' => ['nullable', 'url', 'max:255'],
            'footer_text' => ['nullable', 'string', 'max:500'],
        ];
    }
}
