<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeatherCache extends Model
{
    protected $fillable = [
        'adm4_code',
        'payload_json',
        'fetched_at',
        'expires_at',
        'source_label',
    ];

    protected function casts(): array
    {
        return [
            'fetched_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }
}
