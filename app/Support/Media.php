<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    public static function disk(): string
    {
        return (string) config('filesystems.uploads_disk', 'public');
    }

    /**
     * Resolve a stored image path into a browsable URL.
     */
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (Str::startsWith($path, ['images/', 'build/'])) {
            return asset($path);
        }

        return Storage::disk(self::disk())->url($path);
    }

    /**
     * Store an uploaded image on the configured upload disk.
     */
    public static function store(UploadedFile $file, string $directory, ?string $oldPath = null): string
    {
        $path = $file->store($directory, self::disk());

        if ($oldPath) {
            self::delete($oldPath);
        }

        return $path;
    }

    /**
     * Delete a managed upload (bundled seed assets are never removed).
     */
    public static function delete(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['images/', 'http://', 'https://'])) {
            return;
        }

        Storage::disk(self::disk())->delete($path);
    }
}
