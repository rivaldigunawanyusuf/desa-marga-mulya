<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            [
                'sender_name' => 'Ahmad Fauzi (Kp. Nagrek RT 03/RW 04)',
                'sender_contact' => '081388210045',
                'subject' => 'Pertanyaan Jadwal Pencairan PKH Tahap Berikutnya',
                'body' => 'Selamat pagi staf Desa Marga Mulya, izin bertanya apakah jadwal pencairan bantuan PKH triwulan ini sudah keluar dan apakah kartu KKS lama perlu dibawa saat verifikasi di kantor desa?',
                'is_read' => false,
            ],
            [
                'sender_name' => 'Hendra Wijaya (Mitra Pangan Tangerang)',
                'sender_contact' => '085711234490',
                'subject' => 'Minat Kemitraan Jagung Pipil BUMDes Musim Tanam Mendatang',
                'body' => 'Halo pengurus BUMDes Cipta Mulya Bersih, kami tertarik menanyakan perkiraan waktu tanam dan panen jagung pipil berikutnya di Kampung Nagrek serta standar kadar air yang biasa disiapkan.',
                'is_read' => false,
            ],
            [
                'sender_name' => 'Siti Aminah (Kp. Kebon Baru RT 02/RW 02)',
                'sender_contact' => '081299402211',
                'subject' => 'Konfirmasi Berkas Surat Keterangan Usaha (SKU)',
                'body' => 'Terima kasih atas panduan syarat surat di website desa. Saya sudah menyiapkan pengantar RT/RW dan KTP, rencana besok pagi pukul 09.00 WIB saya datang ke kantor desa.',
                'is_read' => true,
            ],
        ];

        foreach ($messages as $message) {
            Message::updateOrCreate(
                ['sender_name' => $message['sender_name'], 'subject' => $message['subject']],
                $message
            );
        }
    }
}
