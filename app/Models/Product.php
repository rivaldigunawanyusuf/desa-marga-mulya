<?php

namespace App\Models;

use App\Support\TextHelper;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const SECTORS = [
        'bumdes' => 'BUMDes & Hasil Tani',
        'umkm' => 'UMKM Warga',
        'pesisir' => 'Pesisir & Perikanan',
    ];

    public const CATEGORIES = [
        'pertanian' => 'Pertanian',
        'peternakan' => 'Peternakan',
        'umkm' => 'UMKM Warga',
    ];

    public const STATUSES = [
        'tersedia' => 'Tersedia',
        'panen_segera' => 'Panen Segera',
        'masa_tanam' => 'Masa Tanam',
        'habis' => 'Stok Habis',
    ];

    protected $fillable = [
        'name',
        'slug',
        'sector',
        'category',
        'description',
        'price_info',
        'estimated_price',
        'is_current_offer',
        'unit',
        'harvest_info',
        'verification_label',
        'status',
        'seller_name',
        'whatsapp_number',
        'image',
        'image_alt',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'estimated_price' => 'integer',
            'is_current_offer' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function sectorLabel(): string
    {
        return self::SECTORS[$this->sector] ?? ucfirst($this->sector);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusTone(): string
    {
        return match ($this->status) {
            'tersedia' => 'available',
            'panen_segera', 'masa_tanam' => 'pending',
            default => 'empty',
        };
    }

    public function imageUrl(): ?string
    {
        return TextHelper::storageUrl($this->image);
    }

    public function effectiveImageAlt(): string
    {
        return $this->image_alt ?: $this->name;
    }

    public function anchorUrl(): string
    {
        if ($this->sector === 'bumdes') {
            return route('bumdes.index').'#produk-'.$this->slug;
        }

        return route('potensi.index').'#produk-'.$this->slug;
    }

    public function hasVerifiedWhatsapp(): bool
    {
        return TextHelper::isVerifiedPhone($this->whatsapp_number);
    }

    public function whatsappOrderUrl(?string $customQty = null): string
    {
        $qtyText = $customQty ? " sebanyak {$customQty} {$this->unit}" : '';
        $message = "Halo {$this->seller_name}, saya ingin menanyakan ketersediaan dan informasi pemesanan {$this->name}{$qtyText} dari Portal Desa Marga Mulya.";

        return TextHelper::whatsappUrl($this->whatsapp_number, $message);
    }
}
