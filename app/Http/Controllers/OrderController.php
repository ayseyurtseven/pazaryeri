<?php

namespace App\Http\Controllers;

use App\Actions\Orders\RequestReturnAction;
use App\Actions\Orders\SubmitReviewAction;
use App\Actions\Orders\UpdateSubOrderStatusAction;
use App\Enums\SubOrderStatus;
use App\Exceptions\MarketplaceException;
use App\Http\Requests\ReturnStoreRequest;
use App\Http\Requests\ReviewStoreRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SubOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => $request->user()->orders()->with('subOrders.items')->latest()->latest('id')->paginate(15),
        ]);
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        return view('orders.show', [
            'order' => $order->load(['subOrders.seller', 'subOrders.items.returnRequest', 'subOrders.items.review', 'subOrders.items.variant.product']),
        ]);
    }

    public function cancel(SubOrder $subOrder, UpdateSubOrderStatusAction $action): RedirectResponse
    {
        $this->authorize('cancel', $subOrder);

        if ($subOrder->status !== SubOrderStatus::Pending) {
            throw new MarketplaceException('Satıcı hazırlamaya başladığı için bu sipariş artık iptal edilemez.');
        }

        $action->execute($subOrder, SubOrderStatus::Cancelled);

        return back()->with('success', 'Sipariş iptal edildi.');
    }

    public function requestReturn(ReturnStoreRequest $request, OrderItem $item, RequestReturnAction $action): RedirectResponse
    {
        $this->authorize('afterSales', $item);
        $action->execute($item, $request->validated('reason'));

        return back()->with('success', 'İade talebin satıcıya iletildi.');
    }

    public function review(ReviewStoreRequest $request, OrderItem $item, SubmitReviewAction $action): RedirectResponse
    {
        $this->authorize('afterSales', $item);
        $action->execute($request->user(), $item, $request->integer('rating'), $request->validated('comment'));

        return back()->with('success', 'Yorumun yönetici onayına gönderildi.');
    }
}
