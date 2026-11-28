<?php

namespace App\Support;

use App\Models\VillageProfile;
use Illuminate\Http\Request;

class SeoHelper
{
    public static function canonicalUrl(Request $request): string
    {
        $url = $request->url();
        $allowedParams = [];
        foreach (['kategori', 'halaman', 'page'] as $key) {
            $val = $request->query($key);
            if (is_string($val) && trim($val) !== '') {
                $allowedParams[$key] = trim($val);
            }
        }

        if ($allowedParams === []) {
            return $url;
        }

        return $url.'?'.http_build_query($allowedParams);
    }

    public static function isPreviewHost(Request $request): bool
    {
        if (config('app.env') === 'local') {
            return false;
        }

        $host = strtolower($request->getHost());

        return str_contains($host, 'git-') || str_ends_with($host, '.preview.vercel.app');
    }

    public static function formatArticleTitle(string $rawTitle, string $villageName = 'Desa Marga Mulya'): string
    {
        $clean = trim($rawTitle);
        $clean = (string) preg_replace('/\s*[\|\-:]\s*((Kantor|Pemerintah)\s+)?(Desa\s+)?Marga\s+Mulya(\s*,?\s*Mauk)?$/iu', '', $clean);
        $clean = trim($clean, " |-");

        $suffix = ' | '.$villageName;
        if (mb_strlen($clean.$suffix) > 66) {
            $suffix = ' | Marga Mulya';
        }

        return $clean.$suffix;
    }

    /**
     * Skema WebSite untuk halaman beranda sebagai platform pendamping situs pemerintah desa.
     *
     * @return array<string, mixed>
     */
    public static function homeWebsiteSchema(VillageProfile $profile): array
    {
        $about = [
            '@type' => 'GovernmentOrganization',
            'name' => 'Pemerintah '.$profile->village_name,
        ];
        if (! empty($profile->official_website_url)) {
            $about['url'] = $profile->official_website_url;
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'MULYA : Portal Pertanian, Layanan & BUMDes '.$profile->village_name,
            'url' => route('beranda'),
            'inLanguage' => 'id',
            'about' => $about,
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Tim Pengelola Portal MULYA & '.$profile->bumdes_name,
            ],
        ];

        return $schema;
    }

    /**
     * Skema GovernmentOffice untuk halaman /kontak tanpa mencantumkan telepon/email bila belum terverifikasi.
     *
     * @return array<string, mixed>
     */
    public static function governmentOfficeSchema(VillageProfile $profile): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'GovernmentOffice',
            'name' => 'Kantor '.$profile->village_name,
            'url' => $profile->official_website_url ?: route('kontak.index'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $profile->address,
                'addressLocality' => $profile->subdistrict_name,
                'addressRegion' => $profile->province_name,
                'postalCode' => $profile->postal_code ?: '15530',
                'addressCountry' => 'ID',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) ($profile->latitude ?: -6.0364338),
                'longitude' => (float) ($profile->longitude ?: 106.5317341),
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens' => '08:00',
                    'closes' => '15:00',
                ],
            ],
        ];

        if ($profile->hasVerifiedPhone()) {
            $schema['telephone'] = $profile->phone;
        }
        if ($profile->hasVerifiedEmail()) {
            $schema['email'] = $profile->email;
        }

        return $schema;
    }

    /**
     * @param  array<int, array{name:string, url:string}>  $items
     * @return array<string, mixed>
     */
    public static function breadcrumbSchema(array $items): array
    {
        $list = [];
        foreach (array_values($items) as $index => $item) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    public static function whatsappShareUrl(string $text, string $url, string $campaign = 'berbagi_warga'): string
    {
        $utmUrl = $url.(str_contains($url, '?') ? '&' : '?').http_build_query([
            'utm_source' => 'whatsapp',
            'utm_medium' => 'share',
            'utm_campaign' => $campaign,
        ]);

        return 'https://wa.me/?text='.rawurlencode(trim($text)."\n\n".$utmUrl);
    }
}
