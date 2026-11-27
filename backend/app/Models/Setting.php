<?php

namespace App\Models;

use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'updated_by',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Return all settings formatted as an associative array for public/admin consumption.
     *
     * @return array<string, mixed>
     */
    public static function keyValueMap(): array
    {
        $rows = self::query()->get();
        $map = [];

        foreach ($rows as $row) {
            if ($row->type === 'json') {
                $decoded = json_decode((string) $row->value, true);
                $map[$row->key] = is_array($decoded) ? $decoded : [];
            } elseif ($row->type === 'image') {
                $map[$row->key] = $row->value;
                $map[$row->key.'_url'] = MediaService::urlFor($row->value);
            } else {
                $map[$row->key] = $row->value;
            }
        }

        return $map;
    }
}
