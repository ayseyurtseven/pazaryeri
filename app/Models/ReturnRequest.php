<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnRequest extends Model
{
    protected $table = 'returns';

    protected $fillable = [
        'order_item_id',
        'reason',
        'status',
        'refund_amount',
        'seller_note',
        'resolved_at',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'status' => ApprovalStatus::class,
        'resolved_at' => 'datetime',
    ];

    /** @return BelongsTo<OrderItem, $this> */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }
}
