<?php

namespace App\Models;

use App\Support\TextHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    public const CATEGORIES = [
        'berita' => 'Berita Desa',
        'pengumuman' => 'Pengumuman & Bantuan',
        'agenda' => 'Agenda & Musyawarah',
        'layanan' => 'Panduan Layanan Surat',
        'edukasi' => 'Edukasi Tani & Pascapanen',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'thumbnail',
        'image_alt',
        'meta_title',
        'meta_description',
        'wa_share_text',
        'event_date',
        'event_location',
        'related_product_id',
        'source_reference',
        'is_published',
        'published_at',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'event_date' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function relatedProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'related_product_id');
    }

    public function slugHistories(): HasMany
    {
        return $this->hasMany(SlugHistory::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where(function (Builder $q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function thumbnailUrl(): ?string
    {
        return TextHelper::storageUrl($this->thumbnail);
    }

    public function effectiveImageAlt(): string
    {
        return $this->image_alt ?: $this->title;
    }

    public function formattedDate(): string
    {
        return TextHelper::formatDate($this->published_at ?? $this->created_at);
    }

    public function formattedUpdatedDate(): string
    {
        return TextHelper::formatDate($this->updated_at ?? $this->published_at ?? $this->created_at);
    }

    public function whatsappShareUrl(string $canonicalUrl): string
    {
        $utmUrl = $canonicalUrl.(str_contains($canonicalUrl, '?') ? '&' : '?').'utm_source=whatsapp&utm_medium=share&utm_campaign=kabar_desa';
        $lead = $this->wa_share_text ?: $this->title.' (Portal Resmi Desa Marga Mulya)';

        return 'https://wa.me/?text='.rawurlencode($lead."\n\nBaca selengkapnya: ".$utmUrl);
    }
}
