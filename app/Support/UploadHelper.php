<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadHelper
{
    public static function storePublicFile(UploadedFile $file, string $folder): string
    {
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $baseName = $baseName !== '' ? Str::limit($baseName, 40, '') : 'media';
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $filename = $baseName.'-'.Str::lower(Str::random(6)).'.'.$extension;

        $stored = $file->storeAs('uploads/'.trim($folder, '/'), $filename, 'public');

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            ImageVariantService::generateVariantsForStoragePath($stored);
        }

        return $stored;
    }

    public static function deleteUploadedFile(?string $path): void
    {
        // Only remove files placed in uploads/ so seeded reference media stay intact if shared.
        if (! $path || ! str_starts_with($path, 'uploads/')) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }

        $dir = dirname($path);
        $prefix = $dir !== '.' ? $dir.'/' : '';
        $stem = pathinfo($path, PATHINFO_FILENAME);

        foreach (['-480w.webp', '-640w.webp', '-960w.webp', '-1600w.webp', '-og.jpg'] as $suffix) {
            $variant = $prefix.$stem.$suffix;
            if ($disk->exists($variant)) {
                $disk->delete($variant);
            }
        }
    }
}
