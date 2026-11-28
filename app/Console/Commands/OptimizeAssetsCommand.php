<?php

namespace App\Console\Commands;

use App\Support\ImageVariantService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class OptimizeAssetsCommand extends Command
{
    protected $signature = 'media:optimize-assets {--force : Buat ulang seluruh turunan WebP dan OG}';

    protected $description = 'Menghasilkan turunan gambar responsif WebP (640w, 960w, 1600w) dan gambar OG (1200x630) dari folder assets/';

    public function handle(): int
    {
        if (! ImageVariantService::canProcess()) {
            $this->error('Ekstensi PHP GD atau dukungan WebP tidak aktif di lingkungan ini.');

            return self::FAILURE;
        }

        $assetsDir = base_path('assets');
        $variantsDir = $assetsDir.'/variants';
        File::ensureDirectoryExists($variantsDir);

        $files = File::files($assetsDir);
        $count = 0;

        foreach ($files as $file) {
            $ext = strtolower($file->getExtension());
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                continue;
            }

            $stem = pathinfo($file->getFilename(), PATHINFO_FILENAME);
            $marker = "{$variantsDir}/{$stem}-640w.webp";

            if (! $this->option('force') && File::exists($marker) && filemtime($marker) >= $file->getMTime()) {
                continue;
            }

            if (ImageVariantService::generateVariants($file->getPathname(), $variantsDir, $stem)) {
                $count++;
                $size640 = round(filesize($marker) / 1024, 1);
                $this->line("  [OK] {$file->getFilename()} -> {$stem}-640w.webp ({$size640} KB)");
            }
        }

        $this->info("Selesai memproses {$count} gambar ke {$variantsDir}.");

        return self::SUCCESS;
    }
}
