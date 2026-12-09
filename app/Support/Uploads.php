<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Stores uploads directly inside public/uploads so no storage:link symlink
 * is needed (symlinks are often unavailable on shared cPanel hosting).
 */
class Uploads
{
    public static function store(UploadedFile $file, string $folder): string
    {
        $dir = public_path('uploads/' . $folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }
        $name = now()->format('Ymd') . '-' . Str::lower(Str::random(16)) . '.' . $ext;
        $file->move($dir, $name);

        return $name;
    }

    public static function delete(string $folder, ?string $name): void
    {
        if (! $name || str_contains($name, '/') || str_contains($name, chr(92)) || str_contains($name, '..')) {
            return;
        }
        $path = public_path('uploads/' . $folder . '/' . $name);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
