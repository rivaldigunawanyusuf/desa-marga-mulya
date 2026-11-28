<?php

namespace Database\Seeders;

use App\Models\CitizenQuestion;
use Illuminate\Database\Seeder;

class CitizenQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'question' => 'Bagaimana syarat mengurus Surat Keterangan Usaha (SKU) di Kantor Desa Marga Mulya?',
                'was_answered' => true,
                'refusal_reason' => null,
                'matched_sources_json' => [
                    [
                        'title' => 'Panduan Lengkap Syarat Pengurusan Surat Pengantar di Kantor Desa',
                        'url' => '/kabar/panduan-syarat-pengurusan-surat-pengantar-kantor-desa',
                        'type' => 'Panduan Layanan Surat',
                    ],
                ],
                'answer_excerpt' => 'Siapkan surat pengantar RT/RW, asli dan fotokopi KTP-el serta KK, nomor WhatsApp aktif, dan keterangan jenis atau lokasi usaha. Layanan dibuka Senin s.d. Jumat pukul 08.00 s.d. 15.00 WIB.',
                'status' => 'terjawab',
            ],
            [
                'question' => 'Apakah tersedia penyewaan mesin pemipil jagung milik kelompok tani bulan ini?',
                'was_answered' => false,
                'refusal_reason' => 'Belum ada data jadwal atau tarif sewa mesin pemipil di konten CMS terbit',
                'matched_sources_json' => [],
                'answer_excerpt' => 'Maaf, informasi penyewaan mesin pemipil jagung belum tersedia di CMS Desa Marga Mulya. Pertanyaan dicatat sebagai bahan konten berikutnya.',
                'status' => 'belum_terjawab',
            ],
        ];

        foreach ($items as $item) {
            CitizenQuestion::updateOrCreate(
                ['question' => $item['question']],
                $item
            );
        }
    }
}
