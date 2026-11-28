<?php

namespace App\Services;

use App\Models\WeatherCache;
use App\Support\TextHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class BmkgWeatherService
{
    public const DEFAULT_ADM4 = '36.03.08.2008';

    public const SOURCE_ATTRIBUTION = 'Sumber data: API Terbuka BMKG / infoBMKG (Kode Wilayah 36.03.08.2008, Desa Marga Mulya).';

    /**
     * @return array<string, mixed>
     */
    public function getForecast(string $adm4 = self::DEFAULT_ADM4, bool $forceRefresh = false): array
    {
        $adm4 = trim($adm4) !== '' ? trim($adm4) : self::DEFAULT_ADM4;
        $cached = WeatherCache::where('adm4_code', $adm4)->first();

        $shouldFetchLive = $forceRefresh
            || (! app()->runningUnitTests() && (! $cached || $cached->expires_at->isPast()));

        if ($shouldFetchLive) {
            $livePayload = $this->fetchFromBmkg($adm4);
            if ($livePayload !== null) {
                $cached = WeatherCache::updateOrCreate(
                    ['adm4_code' => $adm4],
                    [
                        'payload_json' => json_encode($livePayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        'fetched_at' => now(),
                        'expires_at' => now()->addHours(3),
                        'source_label' => 'API Terbuka BMKG / infoBMKG',
                    ]
                );
            }
        }

        if (! $cached) {
            return $this->emptyForecast($adm4);
        }

        $decoded = json_decode($cached->payload_json, true);
        if (! is_array($decoded) || empty($decoded['data'][0]['cuaca'])) {
            return $this->emptyForecast($adm4, $cached->fetched_at);
        }

        return $this->buildDryingSummary($adm4, $decoded, $cached->fetched_at);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function fetchFromBmkg(string $adm4): ?array
    {
        try {
            $response = Http::timeout(4)
                ->withHeaders([
                    'User-Agent' => 'MULYA-DesaMargaMulya/2.0 (Portal Desa Resmi)',
                    'Accept' => 'application/json',
                ])
                ->get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
                    'adm4' => $adm4,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $json = $response->json();

            return is_array($json) && ! empty($json['data'][0]['cuaca']) ? $json : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $decoded
     * @return array<string, mixed>
     */
    private function buildDryingSummary(string $adm4, array $decoded, ?Carbon $fetchedAt): array
    {
        $daysRaw = $decoded['data'][0]['cuaca'] ?? [];
        $allSlots = [];

        foreach ($daysRaw as $dayGroup) {
            if (! is_array($dayGroup)) {
                continue;
            }
            foreach ($dayGroup as $slot) {
                if (! is_array($slot) || empty($slot['local_datetime'])) {
                    continue;
                }
                $allSlots[] = $slot;
            }
        }

        if ($allSlots === []) {
            return $this->emptyForecast($adm4, $fetchedAt);
        }

        usort($allSlots, fn (array $a, array $b) => strcmp((string) $a['local_datetime'], (string) $b['local_datetime']));

        $nowWib = Carbon::now('Asia/Jakarta');
        $todayStr = $nowWib->format('Y-m-d');
        $tomorrowStr = $nowWib->copy()->addDay()->format('Y-m-d');

        // Jika data cache berasal dari tanggal lampau (misalnya saat offline), petakan dua hari pertama yang tersedia.
        $distinctDates = array_values(array_unique(array_map(
            fn (array $s) => substr((string) $s['local_datetime'], 0, 10),
            $allSlots
        )));

        if (! in_array($todayStr, $distinctDates, true) && count($distinctDates) >= 1) {
            $todayStr = $distinctDates[0];
            $tomorrowStr = $distinctDates[1] ?? $todayStr;
        }

        $daySlots = [
            'today' => [],
            'tomorrow' => [],
        ];

        foreach ($allSlots as $slot) {
            $datePart = substr((string) $slot['local_datetime'], 0, 10);
            $hour = (int) substr((string) $slot['local_datetime'], 11, 2);

            if ($hour < 6 || $hour > 18) {
                continue;
            }

            $scored = $this->scoreSlot($slot);

            if ($datePart === $todayStr) {
                $daySlots['today'][] = $scored;
            } elseif ($datePart === $tomorrowStr) {
                $daySlots['tomorrow'][] = $scored;
            }
        }

        $todayAnalysis = $this->summarizeDay('Hari Ini', $todayStr, $daySlots['today']);
        $tomorrowAnalysis = $this->summarizeDay('Besok', $tomorrowStr, $daySlots['tomorrow']);
        $currentSlot = $daySlots['today'][0] ?? $this->scoreSlot($allSlots[0]);
        $isStale = $fetchedAt ? $fetchedAt->lt(now()->subHours(6)) : true;
        $portalUrl = 'https://www.bmkg.go.id/cuaca/prakiraan-cuaca/'.$adm4;

        $shareWaText = implode("\n", [
            "*Jadwal Jemur Jagung & Gabah Desa Marga Mulya ({$todayAnalysis['date_label']})*",
            "Status Hari Ini: {$todayAnalysis['overall_status']}",
            "Waktu Jemur Terbaik: {$todayAnalysis['window_label']}",
            $todayAnalysis['rain_warning'],
            "Sumber: API Terbuka BMKG ({$adm4})",
            'Lihat rincian per 3 jam: '.route('pertanian.index').'#jadwal-jemur',
        ]);

        return [
            'available' => true,
            'is_stale' => $isStale,
            'adm4_code' => $adm4,
            'location_label' => 'Desa Marga Mulya, Kecamatan Mauk, Kab. Tangerang',
            'fetched_label' => $fetchedAt ? TextHelper::formatDate($fetchedAt).' pukul '.$fetchedAt->timezone('Asia/Jakarta')->format('H.i').' WIB' : 'Baru diperbarui',
            'attribution' => self::SOURCE_ATTRIBUTION,
            'bmkg_portal_url' => $portalUrl,
            'share_wa_text' => $shareWaText,
            'current' => $currentSlot,
            'today' => $todayAnalysis,
            'tomorrow' => $tomorrowAnalysis,
            'threshold_note' => 'Saran jemur ini dihitung dari prakiraan hujan, awan, dan kelembapan BMKG pada jam 08.00 s.d. 15.00 WIB. Tetap lihat langsung kondisi langit sebelum menggelar terpal.',
        ];
    }

    /**
     * @param  array<string, mixed>  $slot
     * @return array<string, mixed>
     */
    private function scoreSlot(array $slot): array
    {
        $temp = (int) ($slot['t'] ?? 29);
        $humidity = (int) ($slot['hu'] ?? 80);
        $cloud = (int) ($slot['tcc'] ?? 70);
        $rainMm = (float) ($slot['tp'] ?? 0.0);
        $windKmh = (float) ($slot['ws'] ?? 8.0);
        $desc = (string) ($slot['weather_desc'] ?? 'Berawan');
        $localDt = (string) ($slot['local_datetime'] ?? now('Asia/Jakarta')->format('Y-m-d H:i:s'));
        $hour = (int) substr($localDt, 11, 2);

        $isRain = $rainMm > 0.2 || str_contains(mb_strtolower($desc), 'hujan') || str_contains(mb_strtolower($desc), 'petir');
        $isLateAfternoonOrNight = $hour >= 16 || $hour < 6;
        $isEarlyMorningDew = $hour >= 6 && $hour < 8;

        if ($isRain) {
            $score = 15;
            $status = 'Tutup Terpal / Hujan';
            $tone = 'empty';
            $isDryWindow = false;
        } elseif ($isLateAfternoonOrNight) {
            $score = 40;
            if ($cloud < 60 && $humidity < 76 && $hour === 16) {
                $score = 48;
            }
            $status = 'Angkat & Simpan';
            $tone = 'pending';
            $isDryWindow = false;
        } elseif ($isEarlyMorningDew) {
            $score = 52;
            $status = 'Embun Pagi (Tunggu 08.00)';
            $tone = 'pending';
            $isDryWindow = false;
        } else {
            $score = 100;
            if ($humidity > 72) {
                $score -= (int) round(($humidity - 72) * 1.4);
            }
            if ($cloud > 50) {
                $score -= (int) round(($cloud - 50) * 0.45);
            }
            if ($windKmh >= 8) {
                $score += 4;
            }
            $score = max(30, min(100, $score));

            // Tutupan awan tebal atau kelembapan tinggi tidak boleh berlabel Optimal Jemur.
            if ($cloud >= 80 || $humidity >= 82) {
                $score = min($score, 64);
            }

            if ($score >= 70 && $cloud < 80 && $humidity < 82) {
                $status = 'Optimal Jemur';
                $tone = 'available';
                $isDryWindow = true;
            } elseif ($score >= 52) {
                $status = 'Cukup Layak';
                $tone = 'pending';
                $isDryWindow = true;
            } else {
                $status = 'Waspada Lembap';
                $tone = 'pending';
                $isDryWindow = false;
            }
        }

        return [
            'time_label' => sprintf('%02d.00 WIB', $hour),
            'hour' => $hour,
            'temp_c' => $temp,
            'humidity_pct' => $humidity,
            'cloud_pct' => $cloud,
            'rain_mm' => round($rainMm, 1),
            'wind_kmh' => round($windKmh, 1),
            'weather_desc' => $desc,
            'weather_icon' => $isRain ? 'rain' : ($cloud < 45 && ! $isLateAfternoonOrNight ? 'sun' : ($cloud < 80 && ! $isLateAfternoonOrNight ? 'cloud-sun' : 'cloud')),
            'is_rain' => $isRain,
            'is_dry_window' => $isDryWindow,
            'score' => $score,
            'status_label' => $status,
            'tone' => $tone,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $slots
     * @return array<string, mixed>
     */
    private function summarizeDay(string $dayTitle, string $dateStr, array $slots): array
    {
        $dryHours = array_values(array_filter($slots, fn ($s) => $s['is_dry_window']));
        $rainSlots = array_values(array_filter($slots, fn ($s) => $s['is_rain']));
        $onlyLateSlots = $slots !== [] && collect($slots)->every(fn ($s) => $s['hour'] >= 16);

        if ($dryHours !== []) {
            $start = $dryHours[0]['time_label'];
            $endHour = min(16, $dryHours[count($dryHours) - 1]['hour'] + 3);
            $windowLabel = sprintf('%s s.d. %02d.00 WIB', str_replace(' WIB', '', $start), $endHour);
        } elseif ($slots === []) {
            $windowLabel = 'Malam / di luar jam jemur (cek besok 08.00 s.d. 11.00 WIB)';
        } elseif ($onlyLateSlots) {
            $windowLabel = 'Jam jemur hari ini sudah selesai (cek besok 08.00 s.d. 11.00 WIB)';
        } else {
            $windowLabel = 'Cuaca kurang cocok untuk menjemur (cek besok 08.00 s.d. 11.00 WIB)';
        }

        if ($slots === []) {
            $rainWarning = 'Jam jemur hari ini sudah lewat. Jika besok pagi cerah, jemur mulai pukul 08.00 WIB.';
        } elseif ($rainSlots !== []) {
            $firstRain = $rainSlots[0];
            $rainWarning = "Diperkirakan turun hujan sekitar {$firstRain['time_label']} ({$firstRain['weather_desc']}, {$firstRain['rain_mm']} mm). Siapkan terpal penutup sebelum jam itu.";
        } elseif ($onlyLateSlots) {
            $rainWarning = 'Menjelang sore udara mulai lembap dan matahari meredup. Segera angkat atau tutup jemuran, lalu lanjutkan besok pagi.';
        } else {
            $rainWarning = 'Tidak ada perkiraan hujan antara pukul 06.00 s.d. 18.00 WIB.';
        }

        if ($dryHours !== []) {
            $overallStatus = $rainSlots === []
                ? (count($dryHours) >= 2 ? 'Cerah, Cocok untuk Menjemur' : 'Bisa Jemur Sebentar')
                : 'Bisa Jemur Sebelum Hujan';
            $overallTone = $rainSlots === [] && count($dryHours) >= 2 ? 'available' : 'pending';
        } elseif ($slots === []) {
            $overallStatus = 'Tunda Jemur (Malam Hari)';
            $overallTone = 'empty';
        } elseif ($onlyLateSlots) {
            $overallStatus = 'Jam Jemur Hari Ini Selesai';
            $overallTone = 'pending';
        } elseif ($rainSlots !== []) {
            $overallStatus = 'Tunda Penjemuran Terbuka';
            $overallTone = 'empty';
        } else {
            $overallStatus = 'Berawan & Lembap, Kurang Panas';
            $overallTone = 'pending';
        }

        $dateObj = Carbon::parse($dateStr, 'Asia/Jakarta');

        $overallIcon = ($rainSlots !== [] && $dryHours === [])
            ? 'rain'
            : ($dryHours !== [] && count($dryHours) >= 2 && $rainSlots === []
                ? 'sun'
                : ($dryHours !== [] ? 'cloud-sun' : 'cloud'));

        return [
            'title' => $dayTitle,
            'date_label' => TextHelper::formatDate($dateObj),
            'window_label' => $windowLabel,
            'overall_status' => $overallStatus,
            'overall_tone' => $overallTone,
            'overall_icon' => $overallIcon,
            'rain_warning' => $rainWarning,
            'slots' => $slots,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyForecast(string $adm4, ?Carbon $fetchedAt = null): array
    {
        return [
            'available' => false,
            'is_stale' => true,
            'adm4_code' => $adm4,
            'location_label' => 'Desa Marga Mulya, Kecamatan Mauk, Kab. Tangerang',
            'fetched_label' => $fetchedAt ? TextHelper::formatDate($fetchedAt).' pukul '.$fetchedAt->timezone('Asia/Jakarta')->format('H.i').' WIB' : 'Belum tersedia',
            'attribution' => self::SOURCE_ATTRIBUTION,
            'bmkg_portal_url' => 'https://www.bmkg.go.id/cuaca/prakiraan-cuaca/'.$adm4,
            'share_wa_text' => '',
            'message' => 'Data prakiraan cuaca BMKG sementara belum tersedia atau masih kosong. Periksa langsung situs infoBMKG sebelum menggelar penjemuran.',
            'current' => null,
            'today' => null,
            'tomorrow' => null,
            'threshold_note' => '',
        ];
    }
}
