<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Tim Layanan & Informasi Desa',
                'email' => 'admin@margamulya.desa.id',
                'role' => 'super_admin',
                'position_title' => 'Pengelola Portal Informasi Desa',
                'password' => Hash::make('margamulya2026'),
            ],
            [
                'name' => 'Tim Pimpinan Desa Marga Mulya',
                'email' => 'kades@margamulya.desa.id',
                'role' => 'super_admin',
                'position_title' => 'Penanggung Jawab Konten Desa',
                'password' => Hash::make('margamulya2026'),
            ],
            [
                'name' => 'Tim Bidang Pelayanan Surat',
                'email' => 'riska@margamulya.desa.id',
                'role' => 'staff',
                'position_title' => 'Operator Bidang Pelayanan Administrasi',
                'password' => Hash::make('stafdesa2026'),
            ],
            [
                'name' => 'Tim Bidang Pemerintahan Desa',
                'email' => 'renita@margamulya.desa.id',
                'role' => 'staff',
                'position_title' => 'Operator Bidang Pemerintahan & Bansos',
                'password' => Hash::make('stafdesa2026'),
            ],
            [
                'name' => 'Tim Pengelola BUMDes Cipta Mulya Bersih',
                'email' => 'bumdes@margamulya.desa.id',
                'role' => 'bumdes',
                'position_title' => 'Pengelola Ekonomi & Pemasaran BUMDes',
                'password' => Hash::make('bumdes2026'),
            ],
            [
                'name' => 'Kontributor Kelompok Tani',
                'email' => 'poktan@margamulya.desa.id',
                'role' => 'kontributor',
                'position_title' => 'Kontributor Data Panen Kelompok Tani',
                'password' => Hash::make('poktan2026'),
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'position_title' => $account['position_title'],
                    'password' => $account['password'],
                    'email_verified_at' => '2026-11-27 09:00:00',
                ]
            );
        }
    }
}
