<?php

namespace App\Models;

use App\Support\TextHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FarmerGroup extends Model
{
    public const TYPES = [
        'poktan' => 'Kelompok Tani (Poktan)',
        'gapoktan' => 'Gabungan Kelompok Tani',
        'unit_bumdes' => 'Unit Tani BUMDes',
    ];

    public const VERIFICATIONS = [
        'terverifikasi' => 'Data Terverifikasi',
        'perlu_verifikasi' => 'Menunggu Konfirmasi Pengurus',
    ];

    protected $fillable = [
        'name',
        'slug',
        'institution_type',
        'kampung_area',
        'commodities',
        'land_area_ha',
        'area_source_note',
        'leader_name',
        'whatsapp_number',
        'is_contact_public',
        'planting_calendar',
        'estimated_harvest_tons',
        'current_stock_tons',
        'harvest_season_note',
        'verification_status',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'land_area_ha' => 'float',
            'estimated_harvest_tons' => 'float',
            'current_stock_tons' => 'float',
            'is_contact_public' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->institution_type] ?? ucfirst($this->institution_type);
    }

    public function verificationLabel(): string
    {
        return self::VERIFICATIONS[$this->verification_status] ?? 'Perlu Verifikasi';
    }

    public function whatsappUrl(): ?string
    {
        if (! $this->is_contact_public || ! TextHelper::isVerifiedPhone($this->whatsapp_number)) {
            return null;
        }

        return TextHelper::whatsappUrl(
            $this->whatsapp_number,
            "Halo pengurus {$this->name} Desa Marga Mulya, saya ingin berkoordinasi mengenai hasil pertanian."
        );
    }
}
