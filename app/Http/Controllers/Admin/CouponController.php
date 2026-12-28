<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(): View
    {
        return view('admin.coupons', ['coupons' => Coupon::query()->latest()->get()]);
    }

    public function store(CouponRequest $request): RedirectResponse
    {
        Coupon::create($this->values($request));

        return back()->with('success', 'Kupon eklendi.');
    }

    public function update(CouponRequest $request, Coupon $coupon): RedirectResponse
    {
        $coupon->update($this->values($request, $coupon));

        return back()->with('success', 'Kupon güncellendi.');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return back()->with('success', 'Kupon silindi.');
    }

    /** @return array<string, mixed> */
    private function values(CouponRequest $request, ?Coupon $coupon = null): array
    {
        return [
            ...$request->validated(),
            'min_total' => $request->validated('min_total') ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
