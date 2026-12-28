<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('checkout_token', 64)->nullable()->unique();
        });
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 30)->nullable()->after('email');
            }
        });
        Schema::table('products', function (Blueprint $table) {
            $table->index(['status', 'category_id']);
            $table->index(['seller_id', 'status']);
        });
        Schema::table('product_variants', function (Blueprint $table) {
            $table->index(['product_id', 'stock']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $table) => $table->dropUnique(['checkout_token']));
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'phone')) {
                $table->dropColumn('phone');
            }
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['status', 'category_id']);
            $table->dropIndex(['seller_id', 'status']);
        });
        Schema::table('product_variants', fn (Blueprint $table) => $table->dropIndex(['product_id', 'stock']));
    }
};
