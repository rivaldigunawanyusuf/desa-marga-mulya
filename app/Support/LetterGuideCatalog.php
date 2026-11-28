<?php

namespace App\Support;

class LetterGuideCatalog
{
    /**
     * Katalog panduan surat layanan warga yang dapat diperiksa berkasnya dan dibagikan lewat WhatsApp.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            [
                'slug' => 'surat-keterangan-usaha-sku',
                'code' => 'SKU',
                'title' => 'Surat Keterangan Usaha (SKU)',
                'meta_title' => 'Syarat & Alur Surat Keterangan Usaha (SKU)',
                'meta_description' => 'Daftar berkas, langkah urus, lama proses, dan ketentuan biaya Surat Keterangan Usaha (SKU) di Kantor Desa Marga Mulya, Mauk.',
                'summary' => 'Surat dari kantor desa yang menyatakan usaha warga memang ada di kampung, biasanya dipakai untuk pinjaman modal atau buka rekening usaha.',
                'processing_time' => 'Selesai di hari yang sama jika berkas RT/RW lengkap dan pejabat penanda tangan ada di kantor.',
                'fee_note' => 'Gratis sesuai aturan pelayanan dasar desa. Tanyakan langsung di loket bila ada keperluan materai sendiri.',
                'lastmod' => '2026-11-27T14:20:00+07:00',
                'requirements' => [
                    'Surat pengantar asli bertanda tangan Ketua RT dan Ketua RW.',
                    'KTP asli yang masih berlaku plus 1 lembar fotokopi.',
                    'Fotokopi Kartu Keluarga (KK) terbaru.',
                    'Alamat kampung lokasi usaha dan jenis dagangan atau jasanya.',
                    'Foto tempat usaha atau dagangan (bila diminta pihak bank).',
                ],
                'steps' => [
                    'Minta surat pengantar dulu ke Ketua RT dan Ketua RW tempat usaha berada.',
                    'Bawa berkas ke loket Bidang Pelayanan Kantor Desa pada hari Senin s.d. Jumat pukul 08.00 s.d. 15.00 WIB.',
                    'Staf desa mengecek kelengkapan berkas dan alamat usaha.',
                    'Surat ditandatangani pimpinan desa, diberi nomor, dan langsung bisa dibawa pulang.',
                ],
                'wa_text' => "Daftar Berkas SKU Kantor Desa Marga Mulya:\n1. Pengantar RT/RW\n2. KTP asli + fotokopi\n3. Fotokopi KK terbaru\n4. Alamat & jenis usaha\nJam layanan: Senin s.d. Jumat 08.00 s.d. 15.00 WIB.",
            ],
            [
                'slug' => 'surat-keterangan-tidak-mampu-sktm',
                'code' => 'SKTM',
                'title' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'meta_title' => 'Syarat & Alur Surat Keterangan Tidak Mampu (SKTM)',
                'meta_description' => 'Daftar berkas pengantar RT/RW, KTP, KK, dan cara mengurus SKTM di Kantor Desa Marga Mulya untuk sekolah, kuliah, atau berobat.',
                'summary' => 'Surat keterangan warga kurang mampu untuk mengurus keringanan biaya sekolah, kuliah, atau biaya rumah sakit.',
                'processing_time' => 'Selesai 1 hari kerja setelah data keluarga dicek staf Bidang Pelayanan dan Bidang Pemerintahan.',
                'fee_note' => 'Gratis sesuai aturan pelayanan dasar desa tanpa pungutan liar.',
                'lastmod' => '2026-11-27T14:20:00+07:00',
                'requirements' => [
                    'Surat pengantar asli dari Ketua RT dan Ketua RW yang menulis tujuan SKTM.',
                    'KTP asli dan fotokopi milik pemohon atau kepala keluarga.',
                    'Fotokopi Kartu Keluarga (KK) terbaru.',
                    'Surat keterangan dari sekolah, kampus, atau rumah sakit jika diminta.',
                    'Nomor HP/WhatsApp keluarga yang aktif.',
                ],
                'steps' => [
                    'Minta pengantar Ketua RT/RW dengan menuliskan keperluan SKTM (untuk sekolah atau berobat).',
                    'Serahkan berkas ke loket Bidang Pelayanan Kantor Desa pada Senin s.d. Jumat pukul 08.00 s.d. 15.00 WIB.',
                    'Staf mencocokkan KTP, KK, dan tujuan pemakaian surat.',
                    'Surat ditandatangani pimpinan desa untuk langsung dipakai atau diteruskan ke kecamatan.',
                ],
                'wa_text' => "Daftar Berkas SKTM Kantor Desa Marga Mulya:\n1. Pengantar RT/RW dengan tujuan jelas\n2. KTP asli + fotokopi\n3. Fotokopi KK terbaru\n4. Surat keterangan sekolah/RS (jika ada)\nJam layanan: Senin s.d. Jumat 08.00 s.d. 15.00 WIB.",
            ],
            [
                'slug' => 'surat-keterangan-domisili',
                'code' => 'Domisili',
                'title' => 'Surat Keterangan Domisili Warga & Usaha',
                'meta_title' => 'Syarat Surat Keterangan Domisili Warga & Usaha',
                'meta_description' => 'Persyaratan Surat Keterangan Domisili tempat tinggal atau tempat usaha di Desa Marga Mulya, Kecamatan Mauk.',
                'summary' => 'Surat keterangan alamat tinggal sementara atau alamat usaha di wilayah Desa Marga Mulya, Mauk.',
                'processing_time' => '1 hari kerja untuk warga perorangan; 1 s.d. 2 hari kerja bila perlu cek alamat tempat usaha.',
                'fee_note' => 'Gratis untuk layanan surat desa; siapkan materai sendiri bila surat ditujukan atas nama badan usaha.',
                'lastmod' => '2026-11-27T14:20:00+07:00',
                'requirements' => [
                    'Surat pengantar Ketua RT dan Ketua RW sesuai kampung tempat tinggal.',
                    'KTP asli dan fotokopi pemilik atau penanggung jawab tempat.',
                    'Fotokopi Kartu Keluarga (KK) terbaru.',
                    'Surat pindah sementara atau pengantar pemilik kontrakan untuk warga pendatang.',
                    'Fotokopi akta pendirian atau surat tugas jika mengajukan atas nama lembaga/perusahaan.',
                ],
                'steps' => [
                    'Lapor ke Ketua RT/RW setempat untuk meminta pengantar domisili sesuai alamat kampung.',
                    'Bawa pengantar RT/RW, KTP, dan KK ke Kantor Desa pada jam kerja.',
                    'Staf desa mencocokkan alamat tinggal atau lokasi tempat usaha.',
                    'Surat Keterangan Domisili ditandatangani dan dicatat di buku register desa.',
                ],
                'wa_text' => "Daftar Berkas Surat Domisili Kantor Desa Marga Mulya:\n1. Pengantar RT/RW sesuai kampung tinggal\n2. KTP asli + fotokopi\n3. Fotokopi KK\n4. Bukti tempat tinggal/kontrakan (untuk pendatang)\nJam layanan: Senin s.d. Jumat 08.00 s.d. 15.00 WIB.",
            ],
            [
                'slug' => 'surat-pengantar-ktp-kk',
                'code' => 'KTP & KK',
                'title' => 'Surat Pengantar KTP-el & Kartu Keluarga',
                'meta_title' => 'Syarat Pengantar KTP-el & Kartu Keluarga (KK)',
                'meta_description' => 'Daftar berkas pengantar bikin KTP baru, pecah KK, atau ubah data kependudukan di Kantor Desa Marga Mulya sebelum ke Kecamatan Mauk.',
                'summary' => 'Surat pengantar dari desa sebelum warga mengurus KTP baru, ganti status, atau pecah Kartu Keluarga ke Kecamatan Mauk.',
                'processing_time' => '1 hari kerja setelah dokumen pendukung perubahan data dicek petugas desa.',
                'fee_note' => 'Gratis tanpa biaya pengurusan surat pengantar di loket desa maupun kecamatan.',
                'lastmod' => '2026-11-27T14:20:00+07:00',
                'requirements' => [
                    'Surat pengantar dari Ketua RT dan Ketua RW.',
                    'Kartu Keluarga (KK) asli dan fotokopi.',
                    'KTP lama (untuk perpanjangan/rusak/ubah data) atau akta kelahiran (untuk KTP pemula usia 17 tahun).',
                    'Bukti perubahan data (buku nikah, surat cerai, akta lahir anak, atau ijazah terakhir).',
                    'Surat keterangan hilang dari kantor polisi jika KTP atau KK hilang.',
                ],
                'steps' => [
                    'Siapkan berkas pendukung ubah data (seperti buku nikah, ijazah, atau akta lahir) bersama pengantar RT/RW.',
                    'Serahkan berkas ke Bidang Pelayanan Kantor Desa pada Senin s.d. Jumat pukul 08.00 s.d. 15.00 WIB.',
                    'Petugas desa membantu mengisi formulir biodata atau pengantar F-1.02.',
                    'Bawa berkas yang sudah ditandatangani ke loket Kecamatan Mauk atau Disdukcapil Kabupaten Tangerang.',
                ],
                'wa_text' => "Daftar Berkas Pengantar KTP & KK Desa Marga Mulya:\n1. Pengantar RT/RW\n2. KK asli & fotokopi\n3. KTP / Akta Kelahiran\n4. Bukti ubah data (Buku Nikah/Ijazah) atau Surat Hilang Polisi\nJam layanan: Senin s.d. Jumat 08.00 s.d. 15.00 WIB.",
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        foreach (self::all() as $guide) {
            if ($guide['slug'] === $slug) {
                return $guide;
            }
        }

        return null;
    }
}
