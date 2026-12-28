@use(App\Enums\SubOrderStatus)
<x-panel title="Siparişler" area="seller">
    @forelse ($subOrders as $subOrder)
        <article class="card">
            <div class="row"><strong>{{ $subOrder->order->order_number }}</strong><x-status :status="$subOrder->status" /></div>
            <p class="muted small" style="margin:4px 0">{{ $subOrder->created_at->format('d.m.Y H:i') }} · Tutar: {{ \App\Support\Money::format($subOrder->subtotal) }} · Komisyon: {{ \App\Support\Money::format($subOrder->commission_amount) }}</p>
            @foreach ($subOrder->items as $item) <div>{{ $item->product_name }} × {{ $item->quantity }}</div> @endforeach
            @php($address = $subOrder->order->address)
            <p class="small">{{ $address['full_name'] ?? '' }}, {{ $address['phone'] ?? '' }}<br>{{ $address['full_address'] ?? $address['address'] ?? '' }}, {{ $address['district'] ?? '' }} / {{ $address['city'] ?? '' }}</p>
            @if ($subOrder->tracking_number) <p>{{ $subOrder->cargo_company }} · {{ $subOrder->tracking_number }}</p> @endif
            <div class="row line" style="justify-content:flex-start" @if (! $subOrder->status->sellerTransitions()) hidden @endif>
                @foreach ($subOrder->status->sellerTransitions() as $next)
                    <form class="row" method="POST" action="{{ route('seller.orders.update', $subOrder) }}" @if ($next === SubOrderStatus::Cancelled) onsubmit="return confirm('Sipariş iptal edilip ödeme iade edilsin mi?')" @endif>
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $next->value }}">
                        @if ($next === SubOrderStatus::Shipped)
                            <input class="input" style="width:170px" name="cargo_company" placeholder="Kargo firması" aria-label="Kargo firması" required>
                            <input class="input" style="width:170px" name="tracking_number" placeholder="Takip numarası" aria-label="Takip numarası" required>
                        @endif
                        <button @class(['primary-button' => $next !== SubOrderStatus::Cancelled, 'ghost-button danger' => $next === SubOrderStatus::Cancelled])>{{ match ($next) {
                            SubOrderStatus::Preparing => 'Hazırlamaya başla', SubOrderStatus::Shipped => 'Kargoya ver',
                            SubOrderStatus::Delivered => 'Teslim edildi', default => 'İptal et',
                        } }}</button>
                    </form>
                @endforeach
            </div>
        </article>
    @empty
        <p>Henüz siparişin yok.</p>
    @endforelse
    <div class="pager">{{ $subOrders->links() }}</div>
</x-panel>
