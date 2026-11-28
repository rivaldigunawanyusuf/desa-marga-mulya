<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $jagungImg = AssetSeederHelper::copyFromAssets(
            'lahan-pertanian-pascapanen.jpg',
            'products/jagung-pipil-bumdes.jpg'
        );
        $gabahImg = AssetSeederHelper::copyFromAssets(
            'sawah-padi-kelompok-tani.jpg',
            'products/gabah-padi-poktan.jpg'
        );
        $kelapaImg = AssetSeederHelper::copyFromAssets(
            'kebun-kelapa-pekarangan-warga.jpg',
            'products/kelapa-kebun-warga.jpg'
        );
        $timunSuriImg = AssetSeederHelper::copyFromAssets(
            'saung-bambu-petani-desa.jpg',
            'products/timun-suri-warga.jpg'
        );
        $umkmJalanImg = AssetSeederHelper::copyFromAssets(
            'jalan-permukiman-dan-umkm-warga.jpg',
            'products/umkm-jasa-warga.jpg'
        );
        $tambakImg = AssetSeederHelper::copyFromAssets(
            'kebun-kelapa-tepi-tambak.jpg',
            'products/pesisir-tambak-mauk.jpg'
        );

        $products = [
            [
                'name' => 'Jagung Pipil Hibrida BUMDes',
                'slug' => 'jagung-pipil-hibrida-bumdes',
                'sector' => 'bumdes',
                'category' => 'pertanian',
                'description' => 'Jagung pipil dari kebun BUMDes di Kampung Nagrek RT 04/RW 04. Panen Mei 2026 terserap 1.930 kg ke Bulog Cikande (Rp6.400/kg), dan saat ini lahan disiapkan untuk musim tanam baru.',
                'price_info' => 'Acuan Bulog Rp6.400/kg (kering KA 14%) · Petani Rp5.500/kg (basah)',
                'estimated_price' => 6400,
                'is_current_offer' => false,
                'unit' => 'kg',
                'harvest_info' => 'Lahan Kp. Nagrek RT 04/RW 04 (riwayat serapan 1.930 kg).',
                'verification_label' => 'Sumber: Tangerang Ekspres & Staf Desa',
                'status' => 'masa_tanam',
                'seller_name' => 'BUMDes Cipta Mulya Bersih',
                'whatsapp_number' => null,
                'image' => $jagungImg,
                'image_alt' => 'Lahan budidaya jagung hibrida BUMDes Cipta Mulya Bersih di Desa Marga Mulya',
                'is_featured' => true,
                'created_at' => '2026-11-22 11:00:00',
                'updated_at' => '2026-11-27 16:00:00',
            ],
            [
                'name' => 'Telur Ayam Segar Unit Ternak Desa',
                'slug' => 'telur-ayam-segar-unit-ternak-desa',
                'sector' => 'bumdes',
                'category' => 'peternakan',
                'description' => 'Telur ayam harian dari unit kandang binaan BUMDes Desa Marga Mulya. Stok dan harga mengikuti hasil kandang hari itu.',
                'price_info' => 'Kisaran pasar Rp28.000/kg (konfirmasi stok lewat formulir)',
                'estimated_price' => 28000,
                'is_current_offer' => false,
                'unit' => 'kg',
                'harvest_info' => 'Unit Peternakan BUMDes Desa Marga Mulya (ambil di lokasi).',
                'verification_label' => 'Terkonfirmasi staf desa (harga kisaran)',
                'status' => 'tersedia',
                'seller_name' => 'Unit Ternak BUMDes Marga Mulya',
                'whatsapp_number' => null,
                'image' => null,
                'image_alt' => 'Foto dokumentasi kandang ayam petelur unit ternak BUMDes Desa Marga Mulya menyusul',
                'is_featured' => true,
                'created_at' => '2026-11-22 11:10:00',
                'updated_at' => '2026-11-27 16:05:00',
            ],
            [
                'name' => 'Gabah & Beras Sawah Kelompok Tani',
                'slug' => 'gabah-beras-sawah-kelompok-tani',
                'sector' => 'bumdes',
                'category' => 'pertanian',
                'description' => 'Hasil panen padi sawah Kelompok Tani Melati dan Kelompok Tani Jamblang. Pembeli luar desa bisa memesan partai besar lewat pengurus BUMDes.',
                'price_info' => 'Acuan Pemerintah Rp6.500/kg (Gabah Kering Panen, KA maks. 25%)',
                'estimated_price' => 6500,
                'is_current_offer' => false,
                'unit' => 'kg',
                'harvest_info' => 'Hamparan Sawah Kelompok Tani Melati & Jamblang',
                'verification_label' => 'Data Kelompok Tani & Acuan HPP Pangan',
                'status' => 'panen_segera',
                'seller_name' => 'Gapoktan & BUMDes Marga Mulya',
                'whatsapp_number' => null,
                'image' => $gabahImg,
                'image_alt' => 'Hamparan persawahan padi milik petani di Desa Marga Mulya Kecamatan Mauk',
                'is_featured' => true,
                'created_at' => '2026-11-22 11:20:00',
                'updated_at' => '2026-11-27 16:10:00',
            ],
            [
                'name' => 'Timun Suri Musiman Petani Marga Mulya',
                'slug' => 'timun-suri-musiman-petani',
                'sector' => 'bumdes',
                'category' => 'pertanian',
                'description' => 'Buah musiman yang banyak ditanam petani Marga Mulya menjelang bulan puasa dan musim kemarau.',
                'price_info' => 'Harga mengikuti ukuran buah saat panen berlangsung',
                'estimated_price' => null,
                'is_current_offer' => false,
                'unit' => 'buah',
                'harvest_info' => 'Lahan Palawija Petani Desa Marga Mulya',
                'verification_label' => 'Jadwal panen menunggu konfirmasi musim 2027',
                'status' => 'masa_tanam',
                'seller_name' => 'Kelompok Tani Desa Marga Mulya',
                'whatsapp_number' => null,
                'image' => $timunSuriImg,
                'image_alt' => 'Saung peristirahatan petani di lahan palawija Desa Marga Mulya',
                'is_featured' => false,
                'created_at' => '2026-11-22 11:30:00',
                'updated_at' => '2026-11-27 16:15:00',
            ],
            [
                'name' => 'Kelapa Butir & Bahan Olahan Kebun Rakyat',
                'slug' => 'kelapa-butir-kebun-rakyat',
                'sector' => 'umkm',
                'category' => 'umkm',
                'description' => 'Kelapa tua dan kelapa muda dari kebun warga sekitar permukiman dan tambak untuk kebutuhan santan, warung, maupun pesanan acara.',
                'price_info' => 'Tanyakan stok dan harga langsung lewat formulir kontak desa',
                'estimated_price' => null,
                'is_current_offer' => false,
                'unit' => 'butir',
                'harvest_info' => 'Kebun pekarangan warga Kampung Bebulak dan sekitarnya',
                'verification_label' => 'Data kebun warga (stok disesuaikan)',
                'status' => 'tersedia',
                'seller_name' => 'Unit UMKM Kebun Warga Marga Mulya',
                'whatsapp_number' => null,
                'image' => $kelapaImg,
                'image_alt' => 'Pohon kelapa rakyat di kawasan pertanian Desa Marga Mulya',
                'is_featured' => false,
                'created_at' => '2026-11-22 11:40:00',
                'updated_at' => '2026-11-27 16:20:00',
            ],
            [
                'name' => 'Usaha Jasa Persewaan Perlengkapan Acara & UMKM Jalan Desa',
                'slug' => 'jasa-umkm-perlengkapan-warga',
                'sector' => 'umkm',
                'category' => 'umkm',
                'description' => 'Usaha warga di sepanjang jalan utama desa, termasuk sewa tenda hajatan, perlengkapan acara, dan usaha harian warga.',
                'price_info' => 'Tarif menyesuaikan paket kebutuhan acara',
                'estimated_price' => null,
                'is_current_offer' => false,
                'unit' => 'paket',
                'harvest_info' => 'Jalan Utama Desa Marga Mulya',
                'verification_label' => 'Perlu Verifikasi (menunggu izin kontak pemilik)',
                'status' => 'tersedia',
                'seller_name' => 'Sekretariat Direktori UMKM Desa',
                'whatsapp_number' => null,
                'image' => $umkmJalanImg,
                'image_alt' => 'Suasana usaha mandiri warga sepanjang jalan permukiman Desa Marga Mulya',
                'is_featured' => false,
                'created_at' => '2026-11-22 11:50:00',
                'updated_at' => '2026-11-27 16:25:00',
            ],
            [
                'name' => 'Potensi Tambak Perikanan & Pesisir Kecamatan Mauk',
                'slug' => 'potensi-tambak-perikanan-pesisir-mauk',
                'sector' => 'pesisir',
                'category' => 'umkm',
                'description' => 'Hamparan tambak ikan air payau dan kebun kelapa di wilayah pesisir Desa Marga Mulya, tempat bekerja sekitar 30 nelayan setempat.',
                'price_info' => 'Info potensi wilayah (belum melayani pesanan langsung)',
                'estimated_price' => null,
                'is_current_offer' => false,
                'unit' => 'kg',
                'harvest_info' => 'Kawasan Tambak Pesisir Desa Marga Mulya',
                'verification_label' => 'Perlu Verifikasi (pendataan pengelola tambak)',
                'status' => 'masa_tanam',
                'seller_name' => 'Pendataan Potensi Pesisir Desa Marga Mulya',
                'whatsapp_number' => null,
                'image' => $tambakImg,
                'image_alt' => 'Kawasan tambak pesisir dan barisan pohon kelapa Desa Marga Mulya',
                'is_featured' => false,
                'created_at' => '2026-11-22 12:00:00',
                'updated_at' => '2026-11-27 16:30:00',
            ],
        ];

        Product::withoutTimestamps(function () use ($products): void {
            foreach ($products as $product) {
                Product::updateOrCreate(
                    ['slug' => $product['slug']],
                    $product
                );
            }
        });
    }
}
