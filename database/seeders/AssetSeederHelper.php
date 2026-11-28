<?php

namespace Database\Seeders;

use App\Support\ImageVariantService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AssetSeederHelper
{
    /**
     * Salin file dokumentasi kunjungan desa beserta turunan responsif WebP dan OG ke storage publik.
     */
    public static function copyFromAssets(string $sourceFilename, string $targetRelativePath): string
    {
        $sourcePath = base_path('assets/'.$sourceFilename);
        if (! File::exists($sourcePath)) {
            throw new RuntimeException("File aset sumber tidak ditemukan: {$sourcePath}");
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($targetRelativePath)) {
            $directory = dirname($targetRelativePath);
            if ($directory !== '.' && ! $disk->exists($directory)) {
                $disk->makeDirectory($directory);
            }

            File::copy($sourcePath, $disk->path($targetRelativePath));
        }

        self::syncImageVariants($sourceFilename, $sourcePath, $targetRelativePath);

        return $targetRelativePath;
    }

    private static function syncImageVariants(string $sourceFilename, string $sourcePath, string $targetRelativePath): void
    {
        $ext = strtolower(pathinfo($sourceFilename, PATHINFO_EXTENSION));
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return;
        }

        $disk = Storage::disk('public');
        $srcStem = pathinfo($sourceFilename, PATHINFO_FILENAME);
        $targetDir = dirname($targetRelativePath);
        $targetPrefix = $targetDir !== '.' ? $targetDir.'/' : '';
        $targetStem = pathinfo($targetRelativePath, PATHINFO_FILENAME);

        $suffixes = [
            '-480w.webp',
            '-640w.webp',
            '-960w.webp',
            '-1600w.webp',
            '-og.jpg',
        ];

        $anyMissing = false;
        foreach ($suffixes as $suffix) {
            $targetVariant = $targetPrefix.$targetStem.$suffix;
            if ($disk->exists($targetVariant)) {
                continue;
            }

            $prebuilt = base_path('assets/variants/'.$srcStem.$suffix);
            if (File::exists($prebuilt)) {
                File::copy($prebuilt, $disk->path($targetVariant));
            } else {
                $anyMissing = true;
            }
        }

        if ($anyMissing) {
            ImageVariantService::generateVariants($sourcePath, $disk->path($targetDir), $targetStem);
        }
    }
}
