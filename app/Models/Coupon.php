<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_total',
        'starts_at',
        'ends_at',
        'usage_limit',
        'used_count',
        'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_total' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public static function findByCode(string $code): ?self
    {
        return static::query()->where('code', mb_strtoupper(trim($code), 'UTF-8'))->first();
    }

    /** Kupon kullanılamıyorsa nedenini, kullanılabiliyorsa null döndürür. */
    public function problemFor(int $subtotal): ?string
    {
        return match (true) {
            ! $this->is_active => 'Bu kupon artık geçerli değil.',
            $this->starts_at !== null && $this->starts_at->isFuture() => 'Bu kupon henüz başlamadı.',
            $this->ends_at !== null && $this->ends_at->isPast() => 'Bu kuponun süresi dolmuş.',
            $this->usage_limit !== null && $this->used_count >= $this->usage_limit => 'Bu kuponun kullanım sınırı dolmuş.',
            $subtotal < Money::toKurus($this->min_total) => 'Bu kupon için sepet tutarı en az '.Money::format($this->min_total).' olmalı.',
            default => null,
        };
    }

    /** İndirim (kuruş). Ürün tutarını aşamaz; kargoya uygulanmaz. */
    public function discountFor(int $subtotal): int
    {
        $discount = $this->type === 'percentage'
            ? Money::percent($subtotal, $this->value)
            : Money::toKurus($this->value);

        return max(0, min($discount, $subtotal));
    }
}
