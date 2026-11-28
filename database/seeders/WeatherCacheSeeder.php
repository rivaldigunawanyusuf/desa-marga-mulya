<?php

namespace Database\Seeders;

use App\Models\WeatherCache;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class WeatherCacheSeeder extends Seeder
{
    public function run(): void
    {
        $nowWib = Carbon::now('Asia/Jakarta')->startOfHour();
        $today = $nowWib->copy()->startOfDay();
        $tomorrow = $today->copy()->addDay();

        $buildSlot = function (Carbon $dt, int $t, int $tcc, float $tp, int $weather, string $desc, int $hu, float $ws) {
            return [
                'datetime' => $dt->copy()->utc()->toIso8601ZuluString(),
                'local_datetime' => $dt->format('Y-m-d H:i:s'),
                't' => $t,
                'tcc' => $tcc,
                'tp' => $tp,
                'weather' => $weather,
                'weather_desc' => $desc,
                'wd' => 'NE',
                'ws' => $ws,
                'hu' => $hu,
            ];
        };

        $payload = [
            'lokasi' => [
                'adm1' => '36',
                'adm2' => '36.03',
                'adm3' => '36.03.08',
                'adm4' => '36.03.08.2008',
                'desa' => 'Marga Mulya',
                'kecamatan' => 'Mauk',
                'kotkab' => 'Tangerang',
                'provinsi' => 'Banten',
                'lat' => -6.0364338067,
                'lon' => 106.5317341195,
                'timezone' => 'Asia/Jakarta',
            ],
            'data' => [
                [
                    'cuaca' => [
                        [
                            $buildSlot($today->copy()->setTime(7, 0), 27, 45, 0.0, 2, 'Cerah Berawan', 79, 9.5),
                            $buildSlot($today->copy()->setTime(10, 0), 30, 50, 0.0, 2, 'Cerah Berawan', 71, 11.2),
                            $buildSlot($today->copy()->setTime(13, 0), 31, 65, 0.0, 3, 'Berawan', 69, 13.0),
                            $buildSlot($today->copy()->setTime(16, 0), 28, 92, 1.4, 61, 'Hujan Ringan', 82, 10.4),
                            $buildSlot($today->copy()->setTime(19, 0), 27, 90, 0.0, 3, 'Berawan', 85, 8.2),
                        ],
                        [
                            $buildSlot($tomorrow->copy()->setTime(7, 0), 27, 40, 0.0, 1, 'Cerah', 76, 8.0),
                            $buildSlot($tomorrow->copy()->setTime(10, 0), 31, 45, 0.0, 2, 'Cerah Berawan', 68, 12.1),
                            $buildSlot($tomorrow->copy()->setTime(13, 0), 32, 60, 0.0, 2, 'Cerah Berawan', 66, 13.4),
                            $buildSlot($tomorrow->copy()->setTime(16, 0), 29, 85, 0.4, 3, 'Berawan', 78, 9.8),
                            $buildSlot($tomorrow->copy()->setTime(19, 0), 27, 88, 0.0, 3, 'Berawan', 84, 7.5),
                        ],
                    ],
                ],
            ],
        ];

        WeatherCache::updateOrCreate(
            ['adm4_code' => '36.03.08.2008'],
            [
                'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'fetched_at' => now(),
                'expires_at' => now()->addMinutes(5),
                'source_label' => 'API Terbuka BMKG / infoBMKG',
            ]
        );
    }
}
