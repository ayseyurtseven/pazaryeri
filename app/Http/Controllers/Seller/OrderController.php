<?php

namespace App\Http\Controllers\Seller;

use App\Actions\Orders\ResolveReturnAction;
use App\Actions\Orders\UpdateSubOrderStatusAction;
use App\Enums\SubOrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\DecisionRequest;
use App\Http\Requests\SubOrderStatusRequest;
use App\Models\ReturnRequest;
use App\Models\SubOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('seller.orders.index', [
            'subOrders' => $request->user()->seller->subOrders()->paid()->with(['order.user', 'items'])->latest()->latest('id')->paginate(20),
        ]);
    }

    public function update(SubOrderStatusRequest $request, SubOrder $subOrder, UpdateSubOrderStatusAction $action): RedirectResponse
    {
        $this->authorize('manage', $subOrder);
        $action->execute(
            $subOrder,
            SubOrderStatus::from($request->validated('status')),
            $request->validated('cargo_company'),
            $request->validated('tracking_number'),
        );

        return back()->with('success', 'Sipariş durumu güncellendi.');
    }

    public function returns(Request $request): View
    {
        return view('seller.returns.index', [
            'returns' => ReturnRequest::query()
                ->whereHas('orderItem.subOrder', fn ($query) => $query->where('seller_id', $request->user()->seller->id))
                ->with('orderItem.subOrder.order')
                ->latest()->paginate(20),
        ]);
    }

    public function resolveReturn(DecisionRequest $request, ReturnRequest $return, ResolveReturnAction $action): RedirectResponse
    {
        $this->authorize('resolveReturn', $return->orderItem);
        $action->execute($return, $request->boolean('approve'), $request->validated('reason'));

        return back()->with('success', 'İade talebi sonuçlandırıldı.');
    }
}
