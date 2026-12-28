<x-panel title="Siparişler">
    <p><a class="ghost-button" href="{{ route('admin.orders.export') }}">Excel için indir (CSV)</a></p>
    <div class="card table-wrap"><table class="table">
        <thead><tr><th>Sipariş</th><th>Müşteri</th><th>Mağazalar</th><th>Ödeme</th><th class="num">Toplam</th></tr></thead>
        <tbody>
            @foreach ($orders as $order)
                <tr><td>{{ $order->order_number }}<br><span class="muted small">{{ $order->created_at->format('d.m.Y H:i') }}</span></td><td>{{ $order->user->name }}</td>
                    <td>@foreach ($order->subOrders as $subOrder)<div style="margin-bottom:4px">{{ $subOrder->seller->store_name }} <x-status :status="$subOrder->status" /></div>@endforeach</td>
                    <td><x-status :status="$order->payment_status" /></td><td class="num">{{ \App\Support\Money::format($order->total) }}</td></tr>
            @endforeach
        </tbody>
    </table></div>
    <div class="pager">{{ $orders->links() }}</div>
</x-panel>
