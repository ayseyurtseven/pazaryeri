<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403, 'Bu sayfaya yalnızca yönetici erişebilir.');
    }

    public function index()
    {
        $this->ensureAdmin();
        $pendingProducts = DB::table('products')->join('sellers', 'sellers.id', '=', 'products.seller_id')
            ->where('products.status', 'pending')->select('products.*', 'sellers.store_name')->latest('products.created_at')->get();
        $stats = [
            'products' => DB::table('products')->count(),
            'pending' => DB::table('products')->where('status', 'pending')->count(),
            'orders' => DB::table('orders')->count(),
            'users' => DB::table('users')->count(),
        ];
        return view('admin.index', compact('pendingProducts', 'stats'));
    }

    public function approve($id)
    {
        $this->ensureAdmin();
        DB::table('products')->where('id', $id)->where('status', 'pending')->update(['status' => 'approved', 'updated_at' => now()]);
        return back()->with('success', 'Ürün onaylandı ve mağazada yayınlanabilir.');
    }

    public function reject(Request $request, $id)
    {
        $this->ensureAdmin();
        $request->validate(['reason' => 'nullable|string|max:500']);
        DB::table('products')->where('id', $id)->where('status', 'pending')->update(['status' => 'rejected', 'updated_at' => now()]);
        return back()->with('success', 'Ürün reddedildi.');
    }
}
