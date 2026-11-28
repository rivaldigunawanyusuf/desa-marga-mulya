<?php

namespace App\Support;

use GdImage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ImageVariantService
{
    private const WIDTH_SPECS = [
        480 => ['quality' => 62, 'minQuality' => 32, 'maxBytes' => 59392],
        640 => ['quality' => 68, 'minQuality' => 40, 'maxBytes' => 97280],
        960 => ['quality' => 74, 'minQuality' => 45, 'maxBytes' => 148480],
        1600 => ['quality' => 74, 'minQuality' => 42, 'maxBytes' => 180224],
    ];

    public static function canProcess(): bool
    {
        return extension_loaded('gd')
            && function_exists('imagecreatefromstring')
            && function_exists('imagewebp');
    }

    public static function generateVariants(string $sourcePath, string $targetDirectory, string $stem): bool
    {
        if (! self::canProcess() || ! File::isFile($sourcePath)) {
            return false;
        }

        $raw = @file_get_contents($sourcePath);
        if ($raw === false || $raw === '') {
            return false;
        }

        $src = @imagecreatefromstring($raw);
        if (! $src instanceof GdImage) {
            return false;
        }

        $src = self::applyExifOrientation($src, $sourcePath);
        $srcW = imagesx($src);
        $srcH = imagesy($src);

        if ($srcW < 1 || $srcH < 1) {
            imagedestroy($src);

            return false;
        }

        File::ensureDirectoryExists($targetDirectory);

        foreach (self::WIDTH_SPECS as $maxW => $spec) {
            $targetW = min($maxW, $srcW);
            $targetH = max(1, (int) round($srcH * ($targetW / $srcW)));
            $resized = imagecreatetruecolor($targetW, $targetH);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $src, 0, 0, 0, 0, $targetW, $targetH, $srcW, $srcH);

            $dest = rtrim($targetDirectory, '/')."/{$stem}-{$maxW}w.webp";
            $q = $spec['quality'];
            do {
                imagewebp($resized, $dest, $q);
                clearstatcache(true, $dest);
                $bytes = is_file($dest) ? (int) filesize($dest) : 0;
                if ($bytes <= $spec['maxBytes'] || $q <= $spec['minQuality']) {
                    break;
                }
                $q = max($spec['minQuality'], $q - 6);
            } while (true);

            imagedestroy($resized);
        }

        // Hasilkan turunan 1200x630 untuk meta og:image / Twitter Card.
        $ogW = 1200;
        $ogH = 630;
        $ogRatio = $ogW / $ogH;
        $srcRatio = $srcW / $srcH;

        if ($srcRatio > $ogRatio) {
            $cropH = $srcH;
            $cropW = (int) round($srcH * $ogRatio);
            $cropX = (int) round(($srcW - $cropW) / 2);
            $cropY = 0;
        } else {
            $cropW = $srcW;
            $cropH = (int) round($srcW / $ogRatio);
            $cropX = 0;
            $cropY = (int) round(($srcH - $cropH) / 2);
        }

        $ogCanvas = imagecreatetruecolor($ogW, $ogH);
        $bgWhite = imagecolorallocate($ogCanvas, 243, 241, 234);
        imagefill($ogCanvas, 0, 0, $bgWhite);
        imagecopyresampled($ogCanvas, $src, 0, 0, $cropX, $cropY, $ogW, $ogH, max(1, $cropW), max(1, $cropH));
        imagejpeg($ogCanvas, rtrim($targetDirectory, '/')."/{$stem}-og.jpg", 80);
        imagedestroy($ogCanvas);

        imagedestroy($src);

        return true;
    }

    public static function generateVariantsForStoragePath(string $relativePath): void
    {
        $disk = Storage::disk('public');
        if (! $disk->exists($relativePath)) {
            return;
        }

        $fullPath = $disk->path($relativePath);
        $targetDir = dirname($fullPath);
        $stem = pathinfo($relativePath, PATHINFO_FILENAME);

        self::generateVariants($fullPath, $targetDir, $stem);
    }

    private static function applyExifOrientation(GdImage $image, string $path): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;

        return match ($orientation) {
            3 => imagerotate($image, 180, 0) ?: $image,
            6 => imagerotate($image, -90, 0) ?: $image,
            8 => imagerotate($image, 90, 0) ?: $image,
            default => $image,
        };
    }
}
