<?php

namespace App\Models;

use App\Support\TextHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CitizenQuestion extends Model
{
    public const STATUSES = [
        'terjawab' => 'Terjawab',
        'belum_terjawab' => 'Belum Terjawab',
        'dijadikan_konten' => 'Sudah Ditulis Jadi Kabar',
    ];

    protected $fillable = [
        'question',
        'was_answered',
        'refusal_reason',
        'matched_sources_json',
        'answer_excerpt',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'was_answered' => 'boolean',
            'matched_sources_json' => 'array',
        ];
    }

    public function scopeUnanswered(Builder $query): Builder
    {
        return $query->where('status', 'belum_terjawab');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function formattedDate(): string
    {
        return TextHelper::formatDate($this->created_at);
    }
}
