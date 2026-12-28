@use(App\Enums\ApprovalStatus)
<x-panel title="İade talepleri" area="seller">
    @forelse ($returns as $return)
        <article class="card">
            <div class="row"><strong>{{ $return->orderItem->product_name }} × {{ $return->orderItem->quantity }}</strong><x-status :status="$return->status" /></div>
            <p class="muted small">{{ $return->orderItem->subOrder->order->order_number }} · İade tutarı: {{ \App\Support\Money::format($return->refund_amount) }}</p>
            <p>{{ $return->reason }}</p>
            @if ($return->status === ApprovalStatus::Pending) <x-decision :action="route('seller.returns.update', $return)" approve="İadeyi onayla" :reason="true" /> @endif
        </article>
    @empty
        <p>İade talebi yok.</p>
    @endforelse
    <div class="pager">{{ $returns->links() }}</div>
</x-panel>
