<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class TextHelper
{
    private const MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public static function formatDate(?CarbonInterface $date): string
    {
        if (! $date) {
            return '';
        }

        $month = self::MONTHS[(int) $date->format('n')] ?? $date->format('F');

        return $date->format('j').' '.$month.' '.$date->format('Y');
    }

    public static function isVerifiedPhone(?string $phone): bool
    {
        $raw = trim((string) $phone);
        if ($raw === '' || str_contains(mb_strtolower($raw), 'simulasi')) {
            return false;
        }

        $digits = preg_replace('/\D+/', '', $raw);
        if ($digits === '' || str_contains($digits, '0000000')) {
            return false;
        }

        $len = strlen($digits);

        return $len >= 9 && $len <= 15;
    }

    public static function isValidIndonesianWhatsapp(string $input): bool
    {
        $compact = preg_replace('/[\s\-\(\)\.]+/', '', trim($input));
        if ($compact === null || $compact === '' || str_contains($compact, '0000000')) {
            return false;
        }

        return (bool) preg_match('/^(\+?62|0)8[1-9][0-9]{6,11}$/', $compact);
    }

    public static function whatsappUrl(?string $phone, ?string $message = null): string
    {
        if (! self::isVerifiedPhone($phone)) {
            return '#';
        }

        $digits = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (! str_starts_with($digits, '62')) {
            $digits = '62'.$digits;
        }

        $url = 'https://wa.me/'.$digits;

        if ($message !== null && $message !== '') {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }

    public static function storageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return asset('storage/'.$path);
    }

    public static function variantRelativePath(?string $path, string $suffix): ?string
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return null;
        }

        $dir = dirname($path);
        $stem = pathinfo($path, PATHINFO_FILENAME);
        $ext = $suffix === 'og' ? 'jpg' : 'webp';
        $prefix = $dir !== '.' ? $dir.'/' : '';
        $candidate = "{$prefix}{$stem}-{$suffix}.{$ext}";

        return Storage::disk('public')->exists($candidate) ? $candidate : null;
    }

    public static function variantUrl(?string $path, string $suffix): ?string
    {
        $relative = self::variantRelativePath($path, $suffix);

        return $relative ? asset('storage/'.$relative) : null;
    }

    public static function srcset(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $sources = [];
        foreach (['480w' => 480, '640w' => 640, '960w' => 960, '1600w' => 1600] as $suffix => $width) {
            $url = self::variantUrl($path, $suffix);
            if ($url) {
                $sources[] = "{$url} {$width}w";
            }
        }

        return $sources !== [] ? implode(', ', $sources) : null;
    }

    public static function assetVersioned(string $relativePath): string
    {
        $clean = ltrim($relativePath, '/');
        $fullPath = public_path($clean);
        $ver = is_file($fullPath) ? (string) filemtime($fullPath) : '1';

        return asset($clean).'?v='.$ver;
    }

    public static function ogImageUrl(?string $path): ?string
    {
        return self::variantUrl($path, 'og') ?: self::storageUrl($path);
    }

    /**
     * Merender badan artikel aman dengan tautan internal kontekstual, subjudul h2, dan daftar.
     */
    public static function renderArticleBody(string $content): HtmlString
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", trim($content));
        if ($normalized === '') {
            return new HtmlString('');
        }

        $blocks = preg_split("/\n{2,}/", $normalized) ?: [];
        $html = [];

        foreach ($blocks as $block) {
            $block = trim($block);
            if ($block === '') {
                continue;
            }

            if (str_starts_with($block, '## ')) {
                $headingText = self::formatInlineLinks(trim(substr($block, 3)));
                $html[] = '<h2>'.$headingText.'</h2>';
                continue;
            }

            $lines = array_map('trim', explode("\n", $block));

            $allBullets = count($lines) > 0 && collect($lines)->every(fn (string $l) => str_starts_with($l, '- '));
            if ($allBullets) {
                $items = array_map(fn (string $l) => '<li>'.self::formatInlineLinks(trim(substr($l, 2))).'</li>', $lines);
                $html[] = '<ul>'.implode('', $items).'</ul>';
                continue;
            }

            $allNumbered = count($lines) > 0 && collect($lines)->every(fn (string $l) => (bool) preg_match('/^\d+\.\s+/', $l));
            if ($allNumbered) {
                $items = array_map(
                    fn (string $l) => '<li>'.self::formatInlineLinks((string) preg_replace('/^\d+\.\s+/', '', $l)).'</li>',
                    $lines
                );
                $html[] = '<ol>'.implode('', $items).'</ol>';
                continue;
            }

            // Jika paragraf memiliki daftar bullet di baris setelah kalimat pembuka, pisahkan menjadi <p> + <ul>.
            if (count($lines) > 1 && str_starts_with($lines[1], '- ') && ! str_starts_with($lines[0], '- ')) {
                $intro = self::formatInlineLinks(array_shift($lines));
                $html[] = '<p>'.$intro.'</p>';
                $items = [];
                foreach ($lines as $l) {
                    $clean = str_starts_with($l, '- ') ? trim(substr($l, 2)) : $l;
                    $items[] = '<li>'.self::formatInlineLinks($clean).'</li>';
                }
                $html[] = '<ul>'.implode('', $items).'</ul>';
                continue;
            }

            if (count($lines) > 1 && preg_match('/^\d+\.\s+/', $lines[1]) && ! preg_match('/^\d+\.\s+/', $lines[0])) {
                $intro = self::formatInlineLinks(array_shift($lines));
                $html[] = '<p>'.$intro.'</p>';
                $items = array_map(
                    fn (string $l) => '<li>'.self::formatInlineLinks((string) preg_replace('/^\d+\.\s+/', '', $l)).'</li>',
                    $lines
                );
                $html[] = '<ol>'.implode('', $items).'</ol>';
                continue;
            }

            $joined = implode('<br>', array_map([self::class, 'formatInlineLinks'], $lines));
            $html[] = '<p>'.$joined.'</p>';
        }

        return new HtmlString(implode("\n", $html));
    }

    private static function formatInlineLinks(string $text): string
    {
        $escaped = e($text);

        return (string) preg_replace_callback(
            '/\[([^\]]+)\]\(((?:\/[a-zA-Z0-9\-\/_\?#=&%]*)|(?:https:\/\/[^\s\)]+))\)/',
            static function (array $matches): string {
                $label = $matches[1];
                $url = $matches[2];
                if (str_starts_with($url, 'https://')) {
                    return '<a href="'.$url.'" target="_blank" rel="noopener noreferrer">'.$label.'</a>';
                }

                return '<a href="'.$url.'">'.$label.'</a>';
            },
            $escaped
        );
    }
}
