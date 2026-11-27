<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Handles secure public image storage and cleanup via Laravel Storage.
 */
class MediaService
{
    public function storeImage(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public');
    }

    public function replaceImage(?UploadedFile $file, ?string $existingPath, string $directory): ?string
    {
        if (! $file) {
            return $existingPath;
        }

        $newPath = $this->storeImage($file, $directory);

        if ($existingPath) {
            $this->deleteImage($existingPath);
        }

        return $newPath;
    }

    public function deleteImage(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public static function urlFor(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
