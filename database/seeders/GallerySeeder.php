<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Gapura Selamat Datang Desa Marga Mulya',
                'alt_text' => 'Gapura pintu masuk utama Desa Marga Mulya di Kecamatan Mauk Kabupaten Tangerang',
                'media_type' => 'photo',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'gapura-selamat-datang-marga-mulya.jpg',
                    'galleries/gapura-selamat-datang-marga-mulya.jpg'
                ),
                'category' => 'infrastruktur',
                'description' => 'Gerbang masuk utama Desa Marga Mulya di Kecamatan Mauk yang dilalui kendaraan pengangkut hasil pertanian (Dokumentasi tim, 27 Nov 2026).',
                'is_featured' => true,
            ],
            [
                'title' => 'Papan Informasi Lembaga Kantor Desa Marga Mulya',
                'alt_text' => 'Papan informasi kelembagaan resmi di halaman Kantor Desa Marga Mulya',
                'media_type' => 'photo',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'papan-lembaga-kantor-desa.jpg',
                    'galleries/papan-lembaga-kantor-desa.jpg'
                ),
                'category' => 'kegiatan',
                'description' => 'Papan nama Kantor Desa Marga Mulya yang memuat daftar BPD, LPM, BUMDes, PKK, Gapoktan, dan KWT (27 Nov 2026).',
                'is_featured' => true,
            ],
            [
                'title' => 'Hamparan Sawah Persiapan Musim Tanam Baru',
                'alt_text' => 'Hamparan sawah pertanian warga Desa Marga Mulya yang diairi untuk tanam baru',
                'media_type' => 'photo',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'hamparan-sawah-marga-mulya.jpg',
                    'galleries/hamparan-sawah-persiapan-tanam.jpg'
                ),
                'category' => 'pertanian',
                'description' => 'Lahan persawahan warga Desa Marga Mulya pascapanen yang sedang diairi untuk pengolahan musim tanam berikutnya (Dokumentasi tim, 27 Nov 2026).',
                'is_featured' => true,
            ],
            [
                'title' => 'Lahan Pertanian Desa dan Area Pembersihan Pascapanen',
                'alt_text' => 'Lahan terbuka budidaya jagung dan pertanian BUMDes pascapanen di Desa Marga Mulya',
                'media_type' => 'photo',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'lahan-pertanian-pascapanen.jpg',
                    'galleries/lahan-pertanian-pascapanen.jpg'
                ),
                'category' => 'pertanian',
                'description' => 'Area lahan pertanian terbuka yang dikelola bersama petani dan unit ketahanan pangan BUMDes desa (Dokumentasi tim, 27 Nov 2026).',
                'is_featured' => true,
            ],
            [
                'title' => 'Saung Istirahat Petani di Tengah Lahan Pertanian',
                'alt_text' => 'Saung bambu tempat istirahat petani di areal sawah Desa Marga Mulya',
                'media_type' => 'photo',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'saung-bambu-petani-desa.jpg',
                    'galleries/saung-bambu-petani.jpg'
                ),
                'category' => 'pertanian',
                'description' => 'Saung bambu tempat berkumpul dan beristirahat petani setelah merawat lahan di Desa Marga Mulya (Dokumentasi tim, 27 Nov 2026).',
                'is_featured' => false,
            ],
            [
                'title' => 'Jalan Cor Beton Penghubung Kawasan Tambak Mauk',
                'alt_text' => 'Jalan cor beton desa penghubung wilayah sawah dan kawasan tambak Kecamatan Mauk',
                'media_type' => 'photo',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'jalan-cor-penghubung-tambak.jpg',
                    'galleries/jalan-cor-kawasan-tambak.jpg'
                ),
                'category' => 'infrastruktur',
                'description' => 'Akses jalan beton desa berpatok wilayah Kecamatan Mauk yang mempermudah pengangkutan hasil bumi dan perikanan (Dokumentasi tim, 27 Nov 2026).',
                'is_featured' => false,
            ],
            [
                'title' => 'Kebun Kelapa dan Kawasan Pesisir Tambak Warga',
                'alt_text' => 'Barisan pohon kelapa rakyat di tepi area tambak pesisir Desa Marga Mulya',
                'media_type' => 'photo',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'kebun-kelapa-tepi-tambak.jpg',
                    'galleries/kebun-kelapa-tambak-warga.jpg'
                ),
                'category' => 'pertanian',
                'description' => 'Barisan pohon kelapa rakyat yang berbatasan langsung dengan area tambak perikanan di Desa Marga Mulya (Dokumentasi tim, 27 Nov 2026).',
                'is_featured' => false,
            ],
            [
                'title' => 'Suasana Permukiman dan Usaha Warga Sepanjang Jalan Desa',
                'alt_text' => 'Aktivitas usaha warga dan lingkungan permukiman di koridor jalan utama Desa Marga Mulya',
                'media_type' => 'photo',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'jalan-permukiman-dan-umkm-warga.jpg',
                    'galleries/permukiman-dan-umkm-warga.jpg'
                ),
                'category' => 'umkm',
                'description' => 'Aktivitas warga dan usaha jasa penyewaan perlengkapan acara milik masyarakat di jalan utama desa (Dokumentasi tim, 27 Nov 2026).',
                'is_featured' => false,
            ],
            [
                'title' => 'Koridor Jalan Kampung dan Penerangan Jalan Umum',
                'alt_text' => 'Jalan beton perkampungan warga yang dilengkapi penerangan jalan umum dan pepohonan kelapa',
                'media_type' => 'photo',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'jalan-kampung-dan-pju-desa.jpg',
                    'galleries/jalan-kampung-dan-pju-desa.jpg'
                ),
                'category' => 'infrastruktur',
                'description' => 'Jalan kampung cor beton beserta lampu penerangan jalan di permukiman warga Desa Marga Mulya (27 Nov 2026).',
                'is_featured' => false,
            ],
            [
                'title' => 'Hamparan Kawasan Tambak Pesisir Kecamatan Mauk',
                'alt_text' => 'Pemandangan tambak perikanan air payau dan jalur tepi sawah Desa Marga Mulya',
                'media_type' => 'photo',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'hamparan-tambak-pesisir-mauk.jpg',
                    'galleries/hamparan-tambak-pesisir-mauk.jpg'
                ),
                'category' => 'umkm',
                'description' => 'Hamparan tambak air payau warga di jalur pesisir Desa Marga Mulya Kecamatan Mauk (Dokumentasi tim, 27 Nov 2026).',
                'is_featured' => false,
            ],
            [
                'title' => 'Video Suasana Jalan Desa dan Perkampungan Marga Mulya',
                'alt_text' => 'Cuplikan video suasana jalan dan perkampungan Desa Marga Mulya Kecamatan Mauk',
                'media_type' => 'video',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'video-suasana-jalan-desa-marga-mulya.mp4',
                    'galleries/video-suasana-desa-marga-mulya.mp4'
                ),
                'category' => 'kegiatan',
                'description' => 'Suasana jalan utama dan rumah warga di Desa Marga Mulya tanpa suara narasi (27 Nov 2026).',
                'is_featured' => true,
            ],
            [
                'title' => 'Video Hamparan Lahan Pertanian dan Kebun Warga',
                'alt_text' => 'Cuplikan video lahan pertanian dan kebun kelapa Desa Marga Mulya',
                'media_type' => 'video',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'video-lahan-pertanian-dan-kebun.mp4',
                    'galleries/video-lahan-pertanian-desa.mp4'
                ),
                'category' => 'pertanian',
                'description' => 'Pemandangan sawah terbuka dan kebun kelapa milik warga tanpa suara narasi (27 Nov 2026).',
                'is_featured' => false,
            ],
            [
                'title' => 'Video Akses Jalan Menuju Area Sawah dan Tambak',
                'alt_text' => 'Cuplikan video akses jalan beton menuju area sawah dan tambak Marga Mulya',
                'media_type' => 'video',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'video-akses-jalan-beton-tambak.mp4',
                    'galleries/video-infrastruktur-jalan-tambak.mp4'
                ),
                'category' => 'infrastruktur',
                'description' => 'Akses jalan cor beton yang dilalui kendaraan angkut hasil panen dan tambak tanpa suara narasi (27 Nov 2026).',
                'is_featured' => false,
            ],
            [
                'title' => 'Video Aktivitas Kawasan Pesisir dan Saung UMKM Warga',
                'alt_text' => 'Cuplikan video saung istirahat dan kawasan pesisir tambak warga Marga Mulya',
                'media_type' => 'video',
                'file_path' => AssetSeederHelper::copyFromAssets(
                    'video-kawasan-pesisir-saung-umkm.mp4',
                    'galleries/video-kawasan-saung-umkm.mp4'
                ),
                'category' => 'umkm',
                'description' => 'Suasana saung istirahat dan warung kecil warga di tepi tambak pesisir tanpa suara narasi (27 Nov 2026).',
                'is_featured' => false,
            ],
        ];

        Gallery::withoutTimestamps(function () use ($items): void {
            foreach ($items as $idx => $item) {
                $ts = sprintf('2026-11-27 11:%02d:00', min(59, $idx * 3));
                Gallery::updateOrCreate(
                    ['title' => $item['title']],
                    array_merge($item, [
                        'created_at' => $ts,
                        'updated_at' => $ts,
                    ])
                );
            }
        });
    }
}
