<?php

namespace App\Models;

use App\Support\TextHelper;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    public const CATEGORIES = [
        'kegiatan' => 'Kegiatan Desa',
        'pertanian' => 'Pertanian & Lahan',
        'infrastruktur' => 'Infrastruktur & Wilayah',
        'umkm' => 'UMKM & Ekonomi',
    ];

    protected $fillable = [
        'title',
        'alt_text',
        'media_type',
        'file_path',
        'category',
        'description',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function effectiveAltText(): string
    {
        return $this->alt_text ?: $this->title;
    }

    public function mediaUrl(): string
    {
        return TextHelper::storageUrl($this->file_path) ?? '';
    }
}
