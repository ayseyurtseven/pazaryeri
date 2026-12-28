<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\CartQuantityRequest;
use App\Http\Resources\OrderResource;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Services\CartCalculator;
use App\Services\CartService;
use App\Support\Money;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CartController extends Controller
{
    public function __construct(private readonly CartService $carts, private readonly CartCalculator $calculator) {}

    public function show(Request $request): JsonResponse
    {
        $items = $this->carts->items($this->carts->find($request->user()));
        $totals = $this->calculator->calculate($this->carts->lines($items));

        return response()->json(['data' => [
            'items' => $items->map(fn (CartItem $item) => [
                'id' => $item->id,
                'product' => $item->product->name,
                'slug' => $item->product->slug,
                'variant_id' => $item->variant->id,
                'variant' => $item->variant->label(),
                'price' => $item->variant->finalPrice(),
                'quantity' => $item->quantity,
            ])->values(),
            'subtotal' => Money::toDecimal($totals->subtotal),
            'shipping' => Money::toDecimal($totals->shipping),
            'total' => Money::toDecimal($totals->total),
        ]]);
    }

    public function add(AddToCartRequest $request): JsonResponse
    {
        $variant = ProductVariant::query()->findOrFail($request->integer('variant_id'));
        $this->carts->add($this->carts->findOrCreate($request->user()), $variant, $request->integer('quantity'));

        return $this->show($request)->setStatusCode(201);
    }

    public function update(CartQuantityRequest $request, CartItem $item): JsonResponse
    {
        $this->authorize('manage', $item);
        $this->carts->changeQuantity($item, $request->integer('quantity'));

        return $this->show($request);
    }

    public function remove(Request $request, CartItem $item): JsonResponse
    {
        $this->authorize('manage', $item);
        $item->delete();

        return $this->show($request);
    }

    public function orders(Request $request): AnonymousResourceCollection
    {
        return OrderResource::collection(
            $request->user()->orders()->with('subOrders.items', 'subOrders.seller')->latest()->paginate(20),
        );
    }

    public function order(Order $order): OrderResource
    {
        $this->authorize('view', $order);

        return new OrderResource($order->load('subOrders.items', 'subOrders.seller'));
    }
}
