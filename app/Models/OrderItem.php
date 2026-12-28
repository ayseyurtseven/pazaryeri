<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderItem extends Model
{
    protected $fillable = [
        'sub_order_id',
        'variant_id',
        'product_name',
        'price',
        'quantity',
        'commission_amount',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'commission_amount' => 'decimal:2',
    ];

    /** @return BelongsTo<SubOrder, $this> */
    public function subOrder(): BelongsTo
    {
        return $this->belongsTo(SubOrder::class);
    }

    /** @return BelongsTo<ProductVariant, $this> */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id')->withTrashed();
    }

    /** @return HasOne<ReturnRequest, $this> */
    public function returnRequest(): HasOne
    {
        return $this->hasOne(ReturnRequest::class);
    }

    /** @return HasOne<Review, $this> */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
