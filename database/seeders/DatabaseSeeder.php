<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            VillageProfileSeeder::class,
            OfficialSeeder::class,
            CommodityPriceSeeder::class,
            FarmerGroupSeeder::class,
            ProductSeeder::class,
            PostSeeder::class,
            GallerySeeder::class,
            MessageSeeder::class,
            BuyerInquirySeeder::class,
            CitizenQuestionSeeder::class,
            WeatherCacheSeeder::class,
        ]);
    }
}
