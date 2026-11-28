<?php

namespace App\Models;

use App\Support\TextHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuyerInquiry extends Model
{
    public const STATUSES = [
        'baru' => 'Baru Masuk',
        'diproses' => 'Sedang Diproses BUMDes',
        'selesai' => 'Selesai / Terpenuhi',
    ];

    protected $fillable = [
        'product_id',
        'commodity_name',
        'buyer_name',
        'buyer_institution',
        'buyer_whatsapp',
        'quantity',
        'unit',
        'target_moisture',
        'needed_date',
        'delivery_location',
        'notes',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'target_moisture' => 'float',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeNew(Builder $query): Builder
    {
        return $query->where('status', 'baru');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusTone(): string
    {
        return match ($this->status) {
            'selesai' => 'available',
            'diproses' => 'pending',
            default => 'empty',
        };
    }

    public function formattedDate(): string
    {
        return TextHelper::formatDate($this->created_at);
    }

    public function replyWhatsappUrl(): string
    {
        $message = "Halo {$this->buyer_name}, kami dari pengelola BUMDes Cipta Mulya Bersih Desa Marga Mulya menindaklanjuti permintaan {$this->commodity_name} sebanyak {$this->quantity} {$this->unit} untuk tujuan {$this->delivery_location}.";

        return TextHelper::whatsappUrl($this->buyer_whatsapp, $message);
    }
}
