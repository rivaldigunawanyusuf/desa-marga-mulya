<?php

namespace App\Models;

use App\Support\TextHelper;
use Illuminate\Database\Eloquent\Model;

class CommodityPrice extends Model
{
    protected $fillable = [
        'commodity_name',
        'slug',
        'unit',
        'dry_price_per_kg',
        'dry_standard_moisture',
        'dry_buyer_label',
        'wet_price_per_kg',
        'wet_moisture_range',
        'secondary_price_per_kg',
        'secondary_label',
        'default_initial_moisture',
        'source_authority',
        'effective_date',
        'is_calculator_enabled',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'dry_price_per_kg' => 'integer',
            'dry_standard_moisture' => 'float',
            'wet_price_per_kg' => 'integer',
            'secondary_price_per_kg' => 'integer',
            'default_initial_moisture' => 'float',
            'effective_date' => 'date',
            'is_calculator_enabled' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function formattedEffectiveDate(): string
    {
        return $this->effective_date ? TextHelper::formatDate($this->effective_date) : '';
    }
}
