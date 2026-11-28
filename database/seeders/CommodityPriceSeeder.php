<?php

namespace Database\Seeders;

use App\Models\CommodityPrice;
use Illuminate\Database\Seeder;

class CommodityPriceSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'commodity_name' => 'Jagung Pipil Hibrida',
                'slug' => 'jagung-pipil-hibrida',
                'unit' => 'kg',
                'dry_price_per_kg' => 6400,
                'dry_standard_moisture' => 14.0,
                'dry_buyer_label' => 'Gudang Perum Bulog',
                'wet_price_per_kg' => 5500,
                'wet_moisture_range' => 'KA 18 s.d. 20% tingkat petani',
                'secondary_price_per_kg' => 5800,
                'secondary_label' => 'Acuan peternak (KA 15%)',
                'default_initial_moisture' => 20.0,
                'source_authority' => 'SE Kepala Bapanas No. 457/2026 (10 November 2026)',
                'effective_date' => '2026-11-10',
                'is_calculator_enabled' => true,
                'sort_order' => 1,
                'created_at' => '2026-11-10 10:00:00',
                'updated_at' => '2026-11-10 10:00:00',
            ],
            [
                'commodity_name' => 'Gabah Kering Panen (GKP)',
                'slug' => 'gabah-kering-panen-gkp',
                'unit' => 'kg',
                'dry_price_per_kg' => 6500,
                'dry_standard_moisture' => 25.0,
                'dry_buyer_label' => 'HPP tingkat petani, semua kualitas (KA maks. 25%)',
                'wet_price_per_kg' => 6500,
                'wet_moisture_range' => 'Gabah kering panen tingkat petani (KA maks. 25%)',
                'secondary_price_per_kg' => null,
                'secondary_label' => null,
                'default_initial_moisture' => 25.0,
                'source_authority' => 'Aturan HPP Gabah Bapanas / Inpres Pangan (2025/2026)',
                'effective_date' => '2026-04-08',
                'is_calculator_enabled' => false,
                'sort_order' => 2,
                'created_at' => '2026-11-12 09:30:00',
                'updated_at' => '2026-11-12 09:30:00',
            ],
        ];

        CommodityPrice::withoutTimestamps(function () use ($items): void {
            foreach ($items as $item) {
                CommodityPrice::updateOrCreate(
                    ['slug' => $item['slug']],
                    $item
                );
            }
        });
    }
}
