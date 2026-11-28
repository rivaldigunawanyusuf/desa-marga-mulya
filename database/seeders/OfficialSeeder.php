<?php

namespace Database\Seeders;

use App\Models\Official;
use Illuminate\Database\Seeder;

class OfficialSeeder extends Seeder
{
    public function run(): void
    {
        $officials = [
            [
                'name' => 'Abu Bakar',
                'position' => 'Kepala Desa Marga Mulya',
                'department' => 'Pemerintahan Desa',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Heri Ogong',
                'position' => 'Ketua BUMDes Cipta Mulya Bersih',
                'department' => 'BUMDes',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Riska',
                'position' => 'Staf Bidang Pelayanan Administrasi & Surat Warga',
                'department' => 'Pelayanan & Administrasi',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Renita',
                'position' => 'Staf Bidang Pemerintahan & Pendampingan Bantuan Sosial',
                'department' => 'Pemerintahan Desa',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Pengurus Kelompok Tani Melati',
                'position' => 'Koordinator Budidaya Padi & Palawija',
                'department' => 'Kelompok Tani & Gapoktan',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Pengurus Kelompok Tani Jamblang',
                'position' => 'Koordinator Pengelolaan Lahan Sawah Desa',
                'department' => 'Kelompok Tani & Gapoktan',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'BPD, LPM, PKK, KWT & Karang Taruna',
                'position' => 'Lembaga Kemasyarakatan & Pengawasan Desa',
                'department' => 'Lembaga Desa',
                'sort_order' => 7,
                'is_active' => true,
            ],
        ];

        $timestamp = '2026-11-27 10:00:00';

        Official::withoutTimestamps(function () use ($officials, $timestamp): void {
            foreach ($officials as $item) {
                $item['created_at'] = $timestamp;
                $item['updated_at'] = $timestamp;
                Official::updateOrCreate(
                    ['name' => $item['name'], 'position' => $item['position']],
                    $item
                );
            }
        });
    }
}
