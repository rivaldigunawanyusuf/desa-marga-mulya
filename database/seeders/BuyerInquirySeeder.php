<?php

namespace Database\Seeders;

use App\Models\BuyerInquiry;
use App\Models\Product;
use Illuminate\Database\Seeder;

class BuyerInquirySeeder extends Seeder
{
    public function run(): void
    {
        $jagung = Product::where('slug', 'jagung-pipil-hibrida-bumdes')->first();
        $telur = Product::where('slug', 'telur-ayam-segar-unit-ternak-desa')->first();

        $inquiries = [
            [
                'product_id' => $jagung?->id,
                'commodity_name' => 'Jagung Pipil Hibrida BUMDes',
                'buyer_name' => 'Koperasi Pakan Ternak Mauk (Ilustrasi)',
                'buyer_institution' => 'Usaha Ternak Mandiri Tangerang',
                'buyer_whatsapp' => '6281300001122',
                'quantity' => 500,
                'unit' => 'kg',
                'target_moisture' => 14.0,
                'needed_date' => 'Panen musim tanam berikutnya',
                'delivery_location' => 'Kecamatan Mauk, Kabupaten Tangerang',
                'notes' => 'Contoh simulasi permintaan pembelian: berminat menyerap jagung pipil KA 14 s.d. 15% saat lahan BUMDes memasuki panen.',
                'status' => 'baru',
            ],
            [
                'product_id' => $telur?->id,
                'commodity_name' => 'Telur Ayam Segar Unit Ternak Desa',
                'buyer_institution' => 'Warung Pangan Sejahtera (Ilustrasi)',
                'buyer_name' => 'Ibu Ratna (Ilustrasi)',
                'buyer_whatsapp' => '6285600003344',
                'quantity' => 30,
                'unit' => 'kg',
                'target_moisture' => null,
                'needed_date' => 'Setiap hari Senin',
                'delivery_location' => 'Pasar Mauk, Kab. Tangerang',
                'notes' => 'Contoh simulasi permintaan pembelian rutin mingguan unit ternak BUMDes.',
                'status' => 'diproses',
            ],
        ];

        foreach ($inquiries as $item) {
            BuyerInquiry::updateOrCreate(
                ['buyer_name' => $item['buyer_name'], 'commodity_name' => $item['commodity_name']],
                $item
            );
        }
    }
}
