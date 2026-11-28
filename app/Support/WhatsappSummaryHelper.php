<?php

namespace App\Support;

use App\Models\CommodityPrice;
use App\Models\Post;
use App\Models\VillageProfile;

class WhatsappSummaryHelper
{
    /**
     * Menghasilkan rangkuman mingguan Kabar Tani siap kirim ke grup WA kelompok tani & RT.
     *
     * @param  array<string, mixed>  $weather
     */
    public static function buildWeeklyFarmerSummary(VillageProfile $profile, array $weather): string
    {
        $lines = [
            "*RANGKUMAN KABAR TANI {$profile->village_name}*",
            "{$profile->subdistrict_name}, {$profile->regency_name}",
            '',
        ];

        if (! empty($weather['available']) && ! empty($weather['today'])) {
            $today = $weather['today'];
            $tomorrow = $weather['tomorrow'] ?? null;
            $lines[] = '*1. Jadwal Jemur Hari Ini & Besok (BMKG)*';
            $lines[] = "- Hari ini ({$today['date_label']}): {$today['window_label']} ({$today['overall_status']})";
            if ($tomorrow) {
                $lines[] = "- Besok ({$tomorrow['date_label']}): {$tomorrow['window_label']} ({$tomorrow['overall_status']})";
            }
            $lines[] = "- {$today['rain_warning']}";
            $lines[] = '';
        }

        $prices = CommodityPrice::orderBy('sort_order')->get();
        if ($prices->isNotEmpty()) {
            $lines[] = '*2. Harga Patokan Pemerintah*';
            foreach ($prices as $p) {
                $dry = 'Rp'.number_format($p->dry_price_per_kg, 0, ',', '.').'/kg';
                $wet = $p->wet_price_per_kg ? ' | Tingkat petani: Rp'.number_format($p->wet_price_per_kg, 0, ',', '.').'/kg' : '';
                $lines[] = "- {$p->commodity_name}: {$dry} (KA {$p->dry_standard_moisture}%){$wet}";
            }
            $lines[] = '';
        }

        $posts = Post::published()->latest('published_at')->take(3)->get();
        if ($posts->isNotEmpty()) {
            $lines[] = '*3. Kabar & Layanan Terbaru*';
            foreach ($posts as $post) {
                $url = route('kabar.show', $post->slug).'?utm_source=whatsapp&utm_medium=rangkuman_mingguan';
                $lines[] = "- {$post->title}: {$url}";
            }
            $lines[] = '';
        }

        $portalUrl = route('pertanian.index').'?utm_source=whatsapp&utm_medium=rangkuman_mingguan';
        $lines[] = "Cek Jadwal Jemur & Kalkulator Susut Panen: {$portalUrl}";

        return implode("\n", $lines);
    }
}
