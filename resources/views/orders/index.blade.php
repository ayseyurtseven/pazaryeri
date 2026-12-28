<x-shop title="Siparişlerim">
    <div class="site-container page">
        <h1>Siparişlerim</h1>
        @forelse ($orders as $order)
            <a class="card" style="display:block" href="{{ route('orders.show', $order) }}">
                <div class="row"><strong>{{ $order->order_number }}</strong><strong>{{ \App\Support\Money::format($order->total) }}</strong></div>
                <p class="muted small" style="margin:4px 0 8px">{{ $order->created_at->format('d.m.Y H:i') }} · {{ $order->subOrders->sum(fn ($subOrder) => $subOrder->items->sum('quantity')) }} ürün</p>
                @foreach ($order->subOrders as $subOrder) <x-status :status="$subOrder->status" /> @endforeach
            </a>
        @empty
            <p>Henüz siparişin yok.</p>
            <a class="primary-button" href="{{ route('catalog.index') }}">Alışverişe başla</a>
        @endforelse
        <div class="pager">{{ $orders->links() }}</div>
    </div>
</x-shop>
