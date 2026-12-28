<?php

use App\Support\Money;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sellers', function (Blueprint $table) {
            // Boşsa kategorinin komisyon oranı geçerlidir.
            $table->decimal('commission_rate', 5, 2)->nullable();
            $table->string('rejection_reason', 500)->nullable();
            $table->index('status');
        });

        // Satıcı ürünü silse de eski siparişler korunur.
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
        });
        Schema::table('product_variants', fn (Blueprint $table) => $table->softDeletes());

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();
            $table->string('coupon_code')->nullable();
            $table->decimal('refunded_total', 10, 2)->default(0);
            $table->index('payment_status');
        });

        Schema::table('sub_orders', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('shipping', 10, 2)->default(0);
            $table->timestamp('delivered_at')->nullable();
            $table->index(['seller_id', 'status']);
        });

        Schema::table('order_items', fn (Blueprint $table) => $table->decimal('commission_amount', 10, 2)->default(0));

        Schema::table('returns', function (Blueprint $table) {
            $table->string('seller_note', 500)->nullable();
            $table->timestamp('resolved_at')->nullable();
        });

        Schema::table('seller_payouts', fn (Blueprint $table) => $table->unique(['seller_id', 'period']));
        Schema::table('carts', fn (Blueprint $table) => $table->index('session_id'));

        // Eski kayıtları yeni alanlara taşı.
        DB::table('orders')->where('payment_status', 'demo_paid')->update(['payment_status' => 'paid']);
        foreach (DB::table('sub_orders')->get(['id', 'status', 'updated_at', 'commission_amount']) as $subOrder) {
            $weights = DB::table('order_items')->where('sub_order_id', $subOrder->id)->get(['id', 'price', 'quantity'])
                ->mapWithKeys(fn ($item) => [$item->id => Money::toKurus($item->price) * $item->quantity])->all();
            foreach (Money::allocate(Money::toKurus($subOrder->commission_amount), $weights) as $itemId => $share) {
                DB::table('order_items')->where('id', $itemId)->update(['commission_amount' => Money::toDecimal($share)]);
            }
            DB::table('sub_orders')->where('id', $subOrder->id)->update([
                'subtotal' => Money::toDecimal(array_sum($weights)),
                'delivered_at' => $subOrder->status === 'delivered' ? $subOrder->updated_at : null,
            ]);
        }

        if (DB::getDriverName() === 'mysql') {
            Schema::table('products', fn (Blueprint $table) => $table->fullText('name'));
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            Schema::table('products', fn (Blueprint $table) => $table->dropFullText(['name']));
        }

        Schema::table('carts', fn (Blueprint $table) => $table->dropIndex(['session_id']));
        Schema::table('seller_payouts', function (Blueprint $table) {
            $table->index('seller_id');
            $table->dropUnique(['seller_id', 'period']);
        });
        Schema::table('returns', fn (Blueprint $table) => $table->dropColumn(['seller_note', 'resolved_at']));
        Schema::table('order_items', fn (Blueprint $table) => $table->dropColumn('commission_amount'));
        Schema::table('sub_orders', function (Blueprint $table) {
            $table->index('seller_id');
            $table->dropIndex(['seller_id', 'status']);
            $table->dropColumn(['subtotal', 'discount', 'shipping', 'delivered_at']);
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['payment_status']);
            $table->dropForeign(['coupon_id']);
            $table->dropColumn(['coupon_id', 'coupon_code', 'refunded_total']);
        });
        Schema::table('product_variants', fn (Blueprint $table) => $table->dropSoftDeletes());
        Schema::table('products', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn('is_active');
        });
        Schema::table('sellers', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['commission_rate', 'rejection_reason']);
        });
    }
};
