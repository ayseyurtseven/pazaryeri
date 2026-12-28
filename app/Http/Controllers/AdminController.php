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

    public function reports()
    {
        $this->ensureAdmin();
        $paid = DB::table('orders')->whereIn('payment_status', ['demo_paid', 'paid', 'successful']);
        $stats = [
            'revenue' => (clone $paid)->sum('total'),
            'orders' => (clone $paid)->count(),
            'users' => DB::table('users')->count(),
            'products' => DB::table('products')->where('status', 'approved')->count(),
            'pending_reviews' => DB::table('reviews')->where('is_approved', false)->count(),
        ];
        $daily = (clone $paid)->selectRaw('DATE(created_at) as day, SUM(total) as revenue, COUNT(*) as orders')->where('created_at', '>=', now()->subDays(29))->groupBy('day')->orderBy('day')->get();
        $topProducts = DB::table('order_items')->select('product_name')->selectRaw('SUM(quantity) as sold')->groupBy('product_name')->orderByDesc('sold')->limit(10)->get();
        $pendingReviews = DB::table('reviews')->join('products', 'products.id', '=', 'reviews.product_id')->where('reviews.is_approved', false)->select('reviews.*', 'products.name as product_name')->latest('reviews.created_at')->limit(30)->get();
        return view('admin.reports', compact('stats', 'daily', 'topProducts', 'pendingReviews'));
    }

    public function exportOrders()
    {
        $this->ensureAdmin();
        $rows = DB::table('orders')->join('users', 'users.id', '=', 'orders.user_id')
            ->select('orders.order_number', 'users.name', 'users.email', 'orders.subtotal', 'orders.discount', 'orders.shipping', 'orders.total', 'orders.payment_status', 'orders.created_at')
            ->orderByDesc('orders.created_at')->get();
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Sipariş No', 'Müşteri', 'E-posta', 'Ara Toplam', 'İndirim', 'Kargo', 'Toplam', 'Ödeme Durumu', 'Tarih']);
            foreach ($rows as $row) fputcsv($out, (array) $row);
            fclose($out);
        }, 'arma-siparisler.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function approveReview(int $id)
    {
        $this->ensureAdmin();
        DB::table('reviews')->where('id', $id)->update(['is_approved' => true, 'updated_at' => now()]);
        return back()->with('success', 'Yorum yayınlandı.');
    }

    public function reject(Request $request, $id)
    {
        $this->ensureAdmin();
        $request->validate(['reason' => 'nullable|string|max:500']);
        DB::table('products')->where('id', $id)->where('status', 'pending')->update(['status' => 'rejected', 'updated_at' => now()]);
        return back()->with('success', 'Ürün reddedildi.');
    }
}
