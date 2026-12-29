<?php

namespace App\Http\Controllers;

use App\Actions\Orders\CreateOrderAction;
use App\Actions\Orders\ExpireUnpaidOrdersAction;
use App\Actions\Orders\StartHostedPaymentAction;
use App\Enums\PaymentStatus;
use App\Exceptions\MarketplaceException;
use App\Exceptions\PaymentFailedException;
use App\Http\Requests\CheckoutRequest;
use App\Models\CartItem;
use App\Payments\HostedPaymentGateway;
use App\Payments\PaymentGateway;
use App\Services\AddressBook;
use App\Services\CartCalculator;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $carts, private readonly CartCalculator $calculator) {}

    public function index(Request $request, ExpireUnpaidOrdersAction $expire, PaymentGateway $gateway): View|RedirectResponse
    {
        // Zamanlayıcı çalışmayan sunucularda da yarım kalan ödemeler kapansın.
        $expire->execute(limit: 3);

        $items = $this->carts->items($this->carts->find($request->user()));

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Sepetinde ürün bulunmuyor.');
        }

        $lines = $this->carts->lines($items);
        $coupon = $this->carts->activeCoupon($this->calculator->calculate($lines)->subtotal);

        return view('checkout.index', [
            'groups' => $items->groupBy(fn (CartItem $item) => $item->product->seller_id),
            'totals' => $this->calculator->calculate($lines, $coupon),
            'coupon' => $coupon,
            'hostedPayment' => $gateway instanceof HostedPaymentGateway,
            'checkoutToken' => (string) Str::uuid(),
            'addresses' => $request->user()->addresses()->orderByDesc('is_default')->latest()->get(),
        ]);
    }

    public function place(CheckoutRequest $request, CreateOrderAction $createOrder, StartHostedPaymentAction $startPayment, PaymentGateway $gateway, AddressBook $addressBook): RedirectResponse
    {
        try {
            $order = $createOrder->execute(
                user: $request->user(),
                address: $request->shippingAddress(),
                checkoutToken: $request->validated('checkout_token'),
                couponCode: $this->carts->couponCode(),
                paymentPayload: $request->safe()->only(['demo_card']),
            );
        } catch (PaymentFailedException $exception) {
            return redirect()->route('checkout.failed')->with('error', $exception->getMessage());
        } catch (MarketplaceException $exception) {
            return redirect()->route('cart.index')->with('error', $exception->getMessage());
        }

        $this->carts->removeCoupon();

        if ($order->wasRecentlyCreated && $request->input('address_id') === 'new' && $request->boolean('save_address')) {
            $addressBook->save($request->user(), [
                'title' => 'Adresim',
                ...$request->safe()->only(['city', 'district', 'full_address']),
            ]);
        }

        if ($gateway instanceof HostedPaymentGateway && $order->payment_status === PaymentStatus::Pending) {
            try {
                return redirect()->away($startPayment->execute($order, $gateway, (string) $request->ip()));
            } catch (PaymentFailedException $exception) {
                return redirect()->route('checkout.failed')->with('error', $exception->getMessage());
            }
        }

        return redirect()->route('orders.show', $order)->with('success', 'Siparişin alındı. Demo ödeme: gerçek para çekilmedi.');
    }

    public function failed(): View
    {
        return view('checkout.failed');
    }
}
