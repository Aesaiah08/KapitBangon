<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgramResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'objectives' => $this->objectives,
            'objectives_list' => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->objectives)))),
            'featured_image' => $this->featured_image,
            'featured_image_url' => $this->featured_image_url,
            'program_status' => $this->program_status,
            'is_published' => $this->is_published,
            'author' => $this->whenLoaded('author', fn () => $this->author ? [
                'id' => $this->author->id,
                'name' => $this->author->name,
            ] : null),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
