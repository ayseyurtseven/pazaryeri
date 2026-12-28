<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->where('email', 'admin@example.com')->update(['role' => 'admin']);
        DB::table('users')->whereIn('email', [
            'satici1@example.com', 'satici2@example.com', 'satici3@example.com',
            'satici4@example.com', 'satici5@example.com',
        ])->update(['role' => 'seller']);
    }

    public function down(): void
    {
        DB::table('users')->whereIn('email', [
            'admin@example.com', 'satici1@example.com', 'satici2@example.com',
            'satici3@example.com', 'satici4@example.com', 'satici5@example.com',
        ])->update(['role' => 'customer']);
    }
};
