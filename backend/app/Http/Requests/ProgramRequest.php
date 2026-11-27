<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $programId = $this->route('id') ?? $this->route('program')?->id;

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'nullable',
                'string',
                'max:220',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('programs', 'slug')->ignore($programId),
            ],
            'description' => ['required', 'string'],
            'objectives' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:4096'],
            'remove_featured_image' => ['nullable', 'boolean'],
            'program_status' => ['required', Rule::in(['active', 'planned', 'completed', 'paused'])],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
