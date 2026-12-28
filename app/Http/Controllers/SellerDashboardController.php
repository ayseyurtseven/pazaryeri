<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class SellerDashboardController extends Controller
{
    public function index()
    {
        $seller = auth()->user()->seller;
        abort_unless($seller && auth()->user()->role === 'seller' && $seller->status === 'approved', 403, 'Onaylı satıcı hesabı gereklidir.');
        $products = DB::table('products')->where('seller_id', $seller->id)->latest()->get();
        $stats = [
            'products' => $products->count(),
            'pending' => $products->where('status', 'pending')->count(),
            'approved' => $products->where('status', 'approved')->count(),
        ];
        return view('seller.dashboard', compact('seller', 'products', 'stats'));
    }
}
