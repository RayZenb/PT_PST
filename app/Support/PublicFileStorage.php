<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicFileStorage
{
    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public');
    }

    /**
     * Delete a file from the public disk only if it is an uploaded storage path
     * (never touching seeded public/images assets or external URLs).
     */
    public static function deleteIfManaged(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/', 'images/'])) {
            return;
        }

        $normalized = ltrim($path, '/');
        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }

    public static function isImagePath(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        $ext = strtolower(pathinfo((string) parse_url($path, PHP_URL_PATH), PATHINFO_EXTENSION));

        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true);
    }

    public static function isVideoPath(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        $ext = strtolower(pathinfo((string) parse_url($path, PHP_URL_PATH), PATHINFO_EXTENSION));

        return in_array($ext, ['mp4', 'webm'], true);
    }
}
