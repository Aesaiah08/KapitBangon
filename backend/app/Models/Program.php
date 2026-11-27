<?php

namespace App\Models;

use App\Models\Concerns\Searchable;
use App\Services\MediaService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Program extends Model
{
    use Searchable, SoftDeletes;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_PLANNED = 'planned';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_PAUSED = 'paused';

    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'description',
        'objectives',
        'featured_image',
        'program_status',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        return MediaService::urlFor($this->featured_image);
    }
}
