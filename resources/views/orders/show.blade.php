@use(App\Enums\PaymentStatus)
@use(App\Enums\SubOrderStatus)
@use(App\Support\Money)
<x-shop :title="$order->order_number">
    <div class="site-container page">
        <p class="small"><a class="text-link" href="{{ route('orders.index') }}">Siparişlerim</a></p>
        <h1>{{ $order->order_number }}</h1>
        @if ($order->payment_status === PaymentStatus::Pending)
            <div class="flash error" style="margin-bottom:18px"><p>Bu siparişin ödemesi henüz tamamlanmadı. Tamamlanmazsa sipariş kapanır ve ürünler sepetine döner.
                @if ($url = $order->paymentUrl()) <a class="text-link" href="{{ $url }}">Ödemeye devam et</a> @endif</p></div>
        @endif
        <div class="split">
            <div>
                @foreach ($order->subOrders as $subOrder)
                    <section class="card">
                        <div class="row"><h2 style="margin:0">{{ $subOrder->seller->store_name }}</h2><x-status :status="$subOrder->status" /></div>
                        @if ($subOrder->tracking_number)
                            <p>Kargo: {{ $subOrder->cargo_company }} · Takip no: <strong>{{ $subOrder->tracking_number }}</strong></p>
                        @endif
                        @foreach ($subOrder->items as $item)
                            <div class="line">
                                <div class="row"><strong>{{ $item->product_name }} × {{ $item->quantity }}</strong><span>{{ Money::format(Money::toDecimal(Money::toKurus($item->price) * $item->quantity)) }}</span></div>
                                @if ($item->returnRequest)
                                    <p>İade talebi: <x-status :status="$item->returnRequest->status" /> {{ $item->returnRequest->seller_note }}</p>
                                @endif
                                @if ($subOrder->status === SubOrderStatus::Delivered)
                                    @if (! $item->returnRequest && $subOrder->delivered_at?->addDays(config('marketplace.return_window_days'))->isFuture())
                                        <details style="margin-top:10px"><summary style="cursor:pointer">İade talebi aç</summary>
                                            <form method="POST" action="{{ route('returns.store', $item) }}" style="margin-top:10px">@csrf
                                                <label class="field"><span>İade nedeni</span><textarea class="input" name="reason" minlength="10" maxlength="1500" required></textarea></label>
                                                <button class="ghost-button">Talebi gönder</button>
                                            </form>
                                        </details>
                                    @endif
                                    <details style="margin-top:10px"><summary style="cursor:pointer">{{ $item->review ? 'Yorumunu düzenle' : 'Yorum yaz' }}</summary>
                                        <form method="POST" action="{{ route('reviews.store', $item) }}" style="margin-top:10px">@csrf
                                            <label class="field"><span>Puan</span><select class="input" name="rating">@foreach ([5, 4, 3, 2, 1] as $rating)<option value="{{ $rating }}" @selected($item->review?->rating === $rating)>{{ $rating }}</option>@endforeach</select></label>
                                            <label class="field"><span>Yorum</span><textarea class="input" name="comment" maxlength="2000">{{ $item->review?->comment }}</textarea></label>
                                            <button class="ghost-button">Gönder</button>
                                        </form>
                                    </details>
                                @endif
                            </div>
                        @endforeach
                        @if ($subOrder->status === SubOrderStatus::Pending && $order->payment_status !== PaymentStatus::Pending)
                            <form class="line" method="POST" action="{{ route('orders.cancel', $subOrder) }}" onsubmit="return confirm('Bu mağazanın siparişini iptal etmek istiyor musun?')">@csrf<button class="ghost-button danger">İptal et</button></form>
                        @endif
                    </section>
                @endforeach
            </div>
            <aside class="card stack">
                <h2>Özet</h2>
                <x-status :status="$order->payment_status" />
                <div class="row"><span>Ara toplam</span><span>{{ Money::format($order->subtotal) }}</span></div>
                <div class="row"><span>Kargo</span><span>{{ (float) $order->shipping ? Money::format($order->shipping) : 'Ücretsiz' }}</span></div>
                @if ((float) $order->discount) <div class="row"><span>İndirim {{ $order->coupon_code ? "({$order->coupon_code})" : '' }}</span><span>-{{ Money::format($order->discount) }}</span></div> @endif
                <div class="row line"><strong>Toplam</strong><strong>{{ Money::format($order->total) }}</strong></div>
                @if ((float) $order->refunded_total) <div class="row"><span>İade edilen</span><span>{{ Money::format($order->refunded_total) }}</span></div> @endif
                <div class="line"><h3>Teslimat adresi</h3>
                    {{ $order->address['full_name'] ?? '' }}<br>{{ $order->address['full_address'] ?? $order->address['address'] ?? '' }}<br>{{ $order->address['district'] ?? '' }} / {{ $order->address['city'] ?? '' }}
                </div>
            </aside>
        </div>
    </div>
</x-shop>
