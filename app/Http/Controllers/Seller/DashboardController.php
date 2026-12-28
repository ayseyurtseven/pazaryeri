<?php

namespace App\Http\Controllers\Seller;

use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\SellerApplicationRequest;
use App\Services\SalesReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, SalesReport $report): View
    {
        $seller = $request->user()->seller;

        return view('seller.dashboard', [
            'seller' => $seller,
            'earnings' => $report->sellerEarnings($seller),
            'payouts' => $seller->payouts()->orderByDesc('period')->limit(12)->get(),
            'counts' => [
                'products' => $seller->products()->count(),
                'pending' => $seller->products()->where('status', ApprovalStatus::Pending)->count(),
                'lowStock' => $seller->products()->whereHas('variants', fn ($query) => $query->where('stock', '<=', 3))->count(),
            ],
        ]);
    }

    public function editStore(Request $request): View
    {
        return view('seller.store', ['seller' => $request->user()->seller]);
    }

    public function updateStore(SellerApplicationRequest $request): RedirectResponse
    {
        $request->user()->seller->update($request->validated());

        return back()->with('success', 'Mağaza bilgilerin güncellendi.');
    }
}
