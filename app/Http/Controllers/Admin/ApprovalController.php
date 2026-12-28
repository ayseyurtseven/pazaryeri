<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Sellers\ReviewSellerAction;
use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\DecisionRequest;
use App\Models\Product;
use App\Models\Review;
use App\Models\Seller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Satıcı başvurusu, ürün ve yorum onayları. */
class ApprovalController extends Controller
{
    public function sellers(): View
    {
        return view('admin.sellers', [
            'sellers' => Seller::query()->with('user')->withCount('products')
                ->orderByRaw("CASE status WHEN 'pending' THEN 0 ELSE 1 END")->latest()->paginate(20),
        ]);
    }

    public function decideSeller(DecisionRequest $request, Seller $seller, ReviewSellerAction $action): RedirectResponse
    {
        $action->execute($seller, $request->boolean('approve'), $request->validated('reason'));

        return back()->with('success', $request->boolean('approve') ? 'Satıcı onaylandı.' : 'Satıcı reddedildi.');
    }

    public function products(): View
    {
        return view('admin.products', [
            'products' => Product::query()->with(['seller', 'category', 'variants', 'media'])
                ->orderByRaw("CASE status WHEN 'pending' THEN 0 ELSE 1 END")->latest()->paginate(20),
        ]);
    }

    public function decideProduct(DecisionRequest $request, Product $product): RedirectResponse
    {
        $product->update(['status' => $request->boolean('approve') ? ApprovalStatus::Approved : ApprovalStatus::Rejected]);

        return back()->with('success', $request->boolean('approve') ? 'Ürün yayına alındı.' : 'Ürün reddedildi.');
    }

    public function reviews(): View
    {
        return view('admin.reviews', [
            'reviews' => Review::query()->with(['user', 'product'])->orderBy('is_approved')->latest()->paginate(20),
        ]);
    }

    public function decideReview(DecisionRequest $request, Review $review): RedirectResponse
    {
        $request->boolean('approve') ? $review->update(['is_approved' => true]) : $review->delete();

        return back()->with('success', $request->boolean('approve') ? 'Yorum yayınlandı.' : 'Yorum silindi.');
    }
}
