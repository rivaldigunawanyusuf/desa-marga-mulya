<?php

namespace Database\Seeders;

use App\Models\FarmerGroup;
use Illuminate\Database\Seeder;

class FarmerGroupSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            [
                'name' => 'Unit Ketahanan Pangan BUMDes Cipta Mulya Bersih',
                'slug' => 'unit-tani-bumdes-cipta-mulya-bersih',
                'institution_type' => 'unit_bumdes',
                'kampung_area' => 'Kampung Nagrek RT 04/RW 04',
                'commodities' => 'Jagung Hibrida, Unit Ternak Ayam Petelur',
                'land_area_ha' => 1.10,
                'area_source_note' => 'Tangerang Ekspres, 20 Mei 2026 (sekitar 6.000 m² ditanami jagung dari 1,1 ha lahan)',
                'leader_name' => 'Heri Ogong',
                'whatsapp_number' => null,
                'is_contact_public' => true,
                'planting_calendar' => 'Lahan bekas panen Mei 2026 sudah dibersihkan dan siap tanam ulang menjelang Desember 2026.',
                'estimated_harvest_tons' => 2.00,
                'current_stock_tons' => 0.00,
                'harvest_season_note' => 'Terakhir setor 1.930 kg ke Bulog Cikande (Mei 2026); saat ini persiapan tanam baru',
                'verification_status' => 'terverifikasi',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => '2026-11-20 10:00:00',
                'updated_at' => '2026-11-27 14:00:00',
            ],
            [
                'name' => 'Kelompok Tani Melati',
                'slug' => 'kelompok-tani-melati',
                'institution_type' => 'poktan',
                'kampung_area' => 'Hamparan Sawah Desa Marga Mulya',
                'commodities' => 'Padi Sawah, Palawija (Timun Suri)',
                'land_area_ha' => 20.00,
                'area_source_note' => 'Profil kelompok tani (±20 ha; angka panen pasti menunggu konfirmasi pengurus)',
                'leader_name' => null,
                'whatsapp_number' => null,
                'is_contact_public' => false,
                'planting_calendar' => 'Tanam padi musim hujan Desember s.d. Februari; lanjut palawija saat masuk kemarau.',
                'estimated_harvest_tons' => null,
                'current_stock_tons' => null,
                'harvest_season_note' => 'Kontak pengurus ditampilkan setelah ada izin tertulis',
                'verification_status' => 'perlu_verifikasi',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => '2026-11-20 10:05:00',
                'updated_at' => '2026-11-27 14:00:00',
            ],
            [
                'name' => 'Kelompok Tani Jamblang',
                'slug' => 'kelompok-tani-jamblang',
                'institution_type' => 'poktan',
                'kampung_area' => 'Hamparan Sawah Desa Marga Mulya',
                'commodities' => 'Padi Sawah, Palawija',
                'land_area_ha' => 58.00,
                'area_source_note' => 'Dokumen profil desa (±58 ha); luas tanam aktif 2026 menunggu pembaruan pengurus',
                'leader_name' => null,
                'whatsapp_number' => null,
                'is_contact_public' => false,
                'planting_calendar' => 'Mengikuti jadwal tanam serempak sawah pengairan dan tadah hujan Kecamatan Mauk.',
                'estimated_harvest_tons' => null,
                'current_stock_tons' => null,
                'harvest_season_note' => 'Menunggu catatan panen dan izin publikasi kontak ketua kelompok',
                'verification_status' => 'perlu_verifikasi',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => '2026-11-20 10:10:00',
                'updated_at' => '2026-11-27 14:00:00',
            ],
            [
                'name' => 'Gapoktan Desa Marga Mulya',
                'slug' => 'gapoktan-desa-marga-mulya',
                'institution_type' => 'gapoktan',
                'kampung_area' => 'Kantor Desa Marga Mulya, Jl. Raya Tanjung Kait',
                'commodities' => 'Koordinasi Padi, Jagung, Timun Suri & Sarana Tani',
                'land_area_ha' => null,
                'area_source_note' => 'Papan lembaga Kantor Desa & wawancara staf 27 November 2026',
                'leader_name' => null,
                'whatsapp_number' => null,
                'is_contact_public' => false,
                'planting_calendar' => 'Mengatur giliran air, pupuk subsidi, dan pendampingan penyuluh tani lapangan.',
                'estimated_harvest_tons' => null,
                'current_stock_tons' => null,
                'harvest_season_note' => 'Wadah bersama kelompok tani di bawah binaan Pemerintah Desa Marga Mulya',
                'verification_status' => 'terverifikasi',
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => '2026-11-20 10:15:00',
                'updated_at' => '2026-11-27 14:00:00',
            ],
        ];

        FarmerGroup::withoutTimestamps(function () use ($groups): void {
            foreach ($groups as $group) {
                FarmerGroup::updateOrCreate(
                    ['slug' => $group['slug']],
                    $group
                );
            }
        });
    }
}
