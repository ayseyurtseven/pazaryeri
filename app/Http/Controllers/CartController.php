<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartQuantityRequest;
use App\Http\Requests\CouponCodeRequest;
use App\Models\CartItem;
use App\Services\CartCalculator;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $carts, private readonly CartCalculator $calculator) {}

    public function index(): View
    {
        $items = $this->carts->items($this->carts->find(auth()->user()));
        $lines = $this->carts->lines($items);
        $subtotal = $this->calculator->calculate($lines)->subtotal;
        $coupon = $this->carts->activeCoupon($subtotal);

        return view('cart.index', [
            'groups' => $items->groupBy(fn (CartItem $item) => $item->product->seller_id),
            'totals' => $this->calculator->calculate($lines, $coupon),
            'coupon' => $coupon,
        ]);
    }

    public function update(CartQuantityRequest $request, CartItem $item): RedirectResponse
    {
        $this->authorize('manage', $item);
        $this->carts->changeQuantity($item, $request->integer('quantity'));

        return back()->with('success', 'Sepet güncellendi.');
    }

    public function remove(CartItem $item): RedirectResponse
    {
        $this->authorize('manage', $item);
        $item->delete();

        return back()->with('success', 'Ürün sepetten çıkarıldı.');
    }

    public function applyCoupon(CouponCodeRequest $request): RedirectResponse
    {
        $items = $this->carts->items($this->carts->find(auth()->user()));
        $subtotal = $this->calculator->calculate($this->carts->lines($items))->subtotal;
        $coupon = $this->carts->applyCoupon($request->string('code')->toString(), $subtotal);

        return back()->with('success', "{$coupon->code} kuponu uygulandı.");
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->carts->removeCoupon();

        return back()->with('success', 'Kupon kaldırıldı.');
    }
}
