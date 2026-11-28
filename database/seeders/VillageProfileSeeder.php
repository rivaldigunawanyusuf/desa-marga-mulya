<?php

namespace Database\Seeders;

use App\Models\VillageProfile;
use Illuminate\Database\Seeder;

class VillageProfileSeeder extends Seeder
{
    public function run(): void
    {
        $heroImage = AssetSeederHelper::copyFromAssets(
            'hamparan-sawah-marga-mulya.jpg',
            'hero/hamparan-sawah-marga-mulya.jpg'
        );

        $heroVideo = AssetSeederHelper::copyFromAssets(
            'video-suasana-jalan-desa-marga-mulya.mp4',
            'hero/kunjungan-desa-marga-mulya.mp4'
        );

        foreach ([
            'illus-panorama-desa.jpg' => 'illustrations/illus-panorama-desa.jpg',
            'illus-loket-surat.jpg' => 'illustrations/illus-loket-surat.jpg',
            'illus-jemur-panen.jpg' => 'illustrations/illus-jemur-panen.jpg',
            'illus-pasar-bumdes.jpg' => 'illustrations/illus-pasar-bumdes.jpg',
        ] as $srcFile => $targetPath) {
            AssetSeederHelper::copyFromAssets($srcFile, $targetPath);
        }

        $fixedTimestamp = '2026-11-28 10:15:00';

        VillageProfile::withoutTimestamps(function () use ($heroImage, $heroVideo, $fixedTimestamp): void {
            VillageProfile::updateOrCreate(
                ['id' => 1],
                [
                    'village_name' => 'Desa Marga Mulya',
                    'subdistrict_name' => 'Kecamatan Mauk',
                    'regency_name' => 'Kabupaten Tangerang',
                    'province_name' => 'Provinsi Banten',
                    'tagline' => 'Informasi Layanan Surat, Cuaca Jemur Petani, dan Pasar Hasil Tani BUMDes Desa Marga Mulya',
                    'hero_title' => 'Desa Marga Mulya, Mauk: Layanan Warga, Pertanian & BUMDes',
                    'hero_subtitle' => 'Cek syarat surat dan jadwal PKH dari rumah, pantau jam cerah untuk jemur panen, dan pesan langsung hasil bumi BUMDes Cipta Mulya Bersih.',
                    'hero_media' => $heroImage,
                    'hero_media_type' => 'photo',
                    'hero_video' => $heroVideo,
                    'history' => "Desa Marga Mulya berada di Kecamatan Mauk, Kabupaten Tangerang, Banten. Dalam monografi desa (2023), nama Marga Mulya dimaknai sebagai jalan menuju kebaikan, sesuai keseharian warganya yang hidup dari sawah, kebun kelapa, usaha harian, dan kawasan pesisir.\n\nWebsite ini dibuat untuk memudahkan tiga kebutuhan utama: warga bisa melihat syarat surat sebelum ke kantor desa, petani bisa mengecek cuaca jemur dan harga patokan pangan, serta pembeli luar desa bisa memesan hasil panen BUMDes.",
                    'vision' => 'Mewujudkan Desa Marga Mulya yang mudah diakses pelayanannya, kuat pertaniannya, dan terbuka pengelolaan hasil buminya bersama BUMDes serta kelompok tani.',
                    'mission' => "Menyediakan daftar berkas surat dan info bantuan PKH yang jelas agar warga tidak bolak-balik ke kantor desa.\nMembantu petani membaca prakiraan cuaca jemur BMKG dan menghitung selisih jual basah atau kering.\nMembuka jalur pemesanan jagung pipil, gabah, telur, dan produk usaha warga secara langsung lewat BUMDes.\nMenjaga informasi desa tetap rapi dan mudah diperbarui oleh perangkat desa serta pengurus BUMDes.",
                    'geographic_info' => 'Desa Marga Mulya (kode wilayah 36.03.08.2008) terletak di dataran rendah pesisir Kecamatan Mauk pada koordinat -6.0364, 106.5317. Wilayah desa terbagi menjadi 5 RW dan 25 RT yang mencakup sawah, kebun kelapa warga, jalan cor beton, dan area tambak.',
                    'kampung_list' => 'Kampung Bebulak, Kampung Kebon Baru, Kampung Nagrek, Kompleks TNI-AU',
                    'area_size' => '6,14 km²',
                    'adm4_code' => '36.03.08.2008',
                    'postal_code' => '15530',
                    'latitude' => -6.0364338,
                    'longitude' => 106.5317341,
                    'official_website_url' => 'https://margamulya-mauk.desa.id',
                    'area_bps_km2' => '6,14 km² (BPS Kab. Tangerang, terbit 2025)',
                    'area_monografi_ha' => '700,1 ha (Monografi Desa, November 2023)',
                    'area_podes_km2' => '5,84 km² (BPS Podes 2021)',
                    'population' => 7856,
                    'population_bps' => 8449,
                    'population_bps_note' => 'Estimasi pertengahan 2024, BPS Kab. Tangerang (terbit 2025)',
                    'male_population' => 3854,
                    'female_population' => 4002,
                    'rw_count' => 5,
                    'rt_count' => 25,
                    'farmer_count' => 1180,
                    'stats_source_note' => 'Data resmi: 8.449 jiwa (BPS 2025) serta 7.856 jiwa dan 1.180 petani/buruh tani (Monografi Desa 2023). Luas wilayah tercatat 6,14 km² (BPS 2025), 700,1 ha (Monografi 2023), dan 5,84 km² (Podes 2021).',
                    'idm_year' => 2024,
                    'idm_status' => 'Maju',
                    'idm_score' => '0,7473',
                    'livelihood_breakdown_json' => [
                        ['label' => 'Buruh harian lepas', 'count' => 1200, 'note' => 'Pekerjaan warga terbanyak'],
                        ['label' => 'Buruh tani', 'count' => 900, 'note' => 'Gabungan sektor pertanian'],
                        ['label' => 'Wiraswasta', 'count' => 900, 'note' => 'Usaha dagang dan jasa warga'],
                        ['label' => 'Karyawan swasta', 'count' => 700, 'note' => 'Pekerja pabrik dan jasa'],
                        ['label' => 'Petani', 'count' => 280, 'note' => 'Pemilik atau penggarap lahan'],
                        ['label' => 'Profesi lain', 'count' => 56, 'note' => 'PNS, TNI, POLRI, bidan, perawat, guru'],
                        ['label' => 'Nelayan', 'count' => 30, 'note' => 'Tambak dan pesisir Mauk'],
                    ],
                    'bumdes_name' => 'BUMDes Cipta Mulya Bersih',
                    'bumdes_leader' => 'Heri Ogong',
                    'bumdes_whatsapp' => null,
                    'bumdes_description' => 'BUMDes Cipta Mulya Bersih (Ketua: Heri Ogong) mengelola kebun jagung hibrida di Kampung Nagrek RT 04/RW 04, unit ternak ayam petelur, serta pemasaran hasil panen petani ke Perum Bulog dan pembeli sekitar.',
                    'bumdes_case_summary' => 'Pada Mei 2026, BUMDes Cipta Mulya Bersih menjual 1.930 kg jagung pipil dari lahan Kampung Nagrek RT 04/RW 04 ke Gudang Bulog Cikande seharga Rp6.400/kg atau senilai kotor Rp12.352.000 (Tangerang Ekspres, 20 Mei 2026). Saat itu jagung yang dijemur terlalu lama sempat menyusut beratnya, sehingga pengecekan cuaca dan kadar air 14% kini jadi panduan utama petani.',
                    'poktan_info' => 'Kelompok Tani Melati dan Kelompok Tani Jamblang menggarap padi sawah serta palawija warga bersama Gapoktan Desa Marga Mulya.',
                    'field_quote' => 'Kemarin sempat panen jagung di lahan BUMDes, setelah panen sekarang dibersihkan dulu untuk tanam lagi. Di sini juga ada Kelompok Tani dan unit ternak telur, lalu banyak warga datang menanyakan PKH dan layanan surat pada hari kerja Senin sampai Jumat.',
                    'field_quote_attribution' => 'Wawancara staf pelayanan dan pemerintahan Kantor Desa Marga Mulya, 27 November 2026',
                    'address' => 'Jl. Raya Tanjung Kait, Desa Marga Mulya, Kecamatan Mauk, Kabupaten Tangerang, Provinsi Banten 15530',
                    'operating_hours' => 'Senin s.d. Jumat, 08.00 s.d. 15.00 WIB',
                    'weekend_note' => 'Sabtu, Minggu, dan Hari Libur Nasional kantor tutup',
                    'transport_note' => 'Ojek online masih jarang masuk ke area desa dan warga biasanya naik ojek pangkalan. Pastikan berkas surat sudah lengkap dari rumah sebelum berangkat ke balai desa.',
                    'phone' => null,
                    'whatsapp' => null,
                    'email' => null,
                    'contact_note' => 'Alamat kantor mengacu pada situs resmi margamulya-mauk.desa.id. Nomor telepon dan WhatsApp resmi masih dalam konfirmasi; sementara ini silakan kirim pesan lewat formulir di halaman ini.',
                    'maps_embed_url' => 'https://www.google.com/maps?q=-6.0364338,106.5317341&z=15&output=embed',
                    'footer_about' => 'Website pendamping situs Pemerintah Desa Marga Mulya (margamulya-mauk.desa.id) untuk cek syarat surat, jadwal jemur panen, dan pemesanan hasil tani BUMDes.',
                    'ai_enabled' => true,
                    'seo_meta_title' => 'Desa Marga Mulya Mauk | Portal Layanan, Pertanian & BUMDes',
                    'seo_meta_description' => 'Portal warga dan petani Desa Marga Mulya, Mauk, Tangerang: syarat surat, jadwal jemur BMKG, harga acuan jagung, dan pembelian hasil tani BUMDes.',
                    'created_at' => '2026-11-20 09:00:00',
                    'updated_at' => $fixedTimestamp,
                ]
            );
        });
    }
}
