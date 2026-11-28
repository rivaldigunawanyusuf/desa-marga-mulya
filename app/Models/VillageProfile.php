<?php

namespace App\Models;

use App\Support\TextHelper;
use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    protected $fillable = [
        'village_name',
        'subdistrict_name',
        'regency_name',
        'province_name',
        'tagline',
        'hero_title',
        'hero_subtitle',
        'hero_media',
        'hero_media_type',
        'hero_video',
        'history',
        'vision',
        'mission',
        'geographic_info',
        'kampung_list',
        'area_size',
        'adm4_code',
        'postal_code',
        'latitude',
        'longitude',
        'official_website_url',
        'area_bps_km2',
        'area_monografi_ha',
        'area_podes_km2',
        'population',
        'population_bps',
        'population_bps_note',
        'male_population',
        'female_population',
        'rw_count',
        'rt_count',
        'farmer_count',
        'stats_source_note',
        'idm_year',
        'idm_status',
        'idm_score',
        'livelihood_breakdown_json',
        'bumdes_name',
        'bumdes_leader',
        'bumdes_whatsapp',
        'bumdes_description',
        'bumdes_case_summary',
        'poktan_info',
        'field_quote',
        'field_quote_attribution',
        'address',
        'operating_hours',
        'weekend_note',
        'transport_note',
        'phone',
        'whatsapp',
        'email',
        'contact_note',
        'maps_embed_url',
        'footer_about',
        'ai_enabled',
        'seo_meta_title',
        'seo_meta_description',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'population' => 'integer',
            'population_bps' => 'integer',
            'male_population' => 'integer',
            'female_population' => 'integer',
            'rw_count' => 'integer',
            'rt_count' => 'integer',
            'farmer_count' => 'integer',
            'idm_year' => 'integer',
            'livelihood_breakdown_json' => 'array',
            'ai_enabled' => 'boolean',
        ];
    }

    public function heroMediaUrl(): ?string
    {
        return TextHelper::storageUrl($this->hero_media);
    }

    public function heroVideoUrl(): ?string
    {
        return TextHelper::storageUrl($this->hero_video);
    }

    public function hasVerifiedPhone(): bool
    {
        return TextHelper::isVerifiedPhone($this->phone);
    }

    public function hasVerifiedWhatsapp(): bool
    {
        return TextHelper::isVerifiedPhone($this->whatsapp);
    }

    public function hasVerifiedBumdesWhatsapp(): bool
    {
        return TextHelper::isVerifiedPhone($this->bumdes_whatsapp ?: $this->whatsapp);
    }

    public function hasVerifiedEmail(): bool
    {
        return filled($this->email) && filter_var($this->email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function whatsappUrl(?string $message = null): string
    {
        return TextHelper::whatsappUrl($this->whatsapp, $message);
    }

    public function bumdesWhatsappUrl(?string $message = null): string
    {
        return TextHelper::whatsappUrl($this->bumdes_whatsapp ?: $this->whatsapp, $message);
    }

    /**
     * @return array<int, string>
     */
    public function missionItems(): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $this->mission) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
    }

    /**
     * @return array<int, array{label:string, count:int, note?:string}>
     */
    public function livelihoodRows(): array
    {
        $rows = $this->livelihood_breakdown_json;
        if (! is_array($rows)) {
            return [];
        }

        return $rows;
    }

    public function fullAdministrativeArea(): string
    {
        return trim(implode(', ', array_filter([
            $this->subdistrict_name,
            $this->regency_name,
            $this->province_name,
        ])));
    }
}
