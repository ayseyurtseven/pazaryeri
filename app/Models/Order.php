<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'address',
        'subtotal',
        'discount',
        'shipping',
        'total',
        'payment_status',
        'checkout_token',
        'coupon_id',
        'coupon_code',
        'refunded_total',
    ];

    protected $casts = [
        'address' => 'array',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'shipping' => 'decimal:2',
        'total' => 'decimal:2',
        'refunded_total' => 'decimal:2',
        'payment_status' => PaymentStatus::class,
    ];

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    /** Yarım kalan ödemenin sayfası (yalnızca ödeme bekleyen siparişte). */
    public function paymentUrl(): ?string
    {
        if ($this->payment_status !== PaymentStatus::Pending) {
            return null;
        }

        return $this->payments()->where('status', 'pending')->latest('id')->first()?->raw_response['paymentPageUrl'] ?? null;
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<SubOrder, $this> */
    public function subOrders(): HasMany
    {
        return $this->hasMany(SubOrder::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
