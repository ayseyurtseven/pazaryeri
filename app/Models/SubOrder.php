<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Enums\SubOrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubOrder extends Model
{
    protected $fillable = [
        'order_id',
        'seller_id',
        'status',
        'cargo_company',
        'tracking_number',
        'commission_amount',
        'subtotal',
        'discount',
        'shipping',
        'delivered_at',
    ];

    protected $casts = [
        'commission_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'shipping' => 'decimal:2',
        'delivered_at' => 'datetime',
        'status' => SubOrderStatus::class,
    ];

    /**
     * Ödemesi alınmış siparişler. Satıcı, ödenmemiş siparişi görmez.
     *
     * @param  Builder<SubOrder>  $query
     */
    public function scopePaid(Builder $query): void
    {
        $query->whereHas('order', fn (Builder $order) => $order->whereIn('payment_status', [PaymentStatus::Paid, PaymentStatus::Refunded]));
    }

    /** @return BelongsTo<Order, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** @return BelongsTo<Seller, $this> */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /** @return HasMany<OrderItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
