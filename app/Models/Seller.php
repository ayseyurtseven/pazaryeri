<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use Database\Factories\SellerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seller extends Model
{
    /** @use HasFactory<SellerFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'store_name',
        'slug',
        'description',
        'status',
        'tax_number',
        'iban',
        'commission_rate',
        'rejection_reason',
    ];

    protected $casts = [
        'status' => ApprovalStatus::class,
        'commission_rate' => 'decimal:2',
    ];

    public function isApproved(): bool
    {
        return $this->status === ApprovalStatus::Approved;
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Product, $this> */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /** @return HasMany<SubOrder, $this> */
    public function subOrders(): HasMany
    {
        return $this->hasMany(SubOrder::class);
    }

    /** @return HasMany<SellerPayout, $this> */
    public function payouts(): HasMany
    {
        return $this->hasMany(SellerPayout::class);
    }
}
