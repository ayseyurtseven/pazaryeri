@use(App\Enums\ApprovalStatus)
<x-panel title="Satıcılar">
    @forelse ($sellers as $seller)
        <article class="card">
            <div class="row"><h3>{{ $seller->store_name }}</h3><x-status :status="$seller->status" /></div>
            <p>{{ $seller->user->name }} · {{ $seller->user->email }}<br><span class="muted small">Vergi no: {{ $seller->tax_number ?? '-' }} · IBAN: {{ $seller->iban ?? '-' }} · {{ $seller->products_count }} ürün</span></p>
            <x-decision :action="route('admin.sellers.decide', $seller)" :approve="$seller->status === ApprovalStatus::Approved ? null : 'Onayla'" :reject="$seller->status === ApprovalStatus::Rejected ? null : ($seller->status === ApprovalStatus::Approved ? 'Mağazayı kapat' : 'Reddet')" :reason="true" />
        </article>
    @empty
        <p>Satıcı yok.</p>
    @endforelse
    <div class="pager">{{ $sellers->links() }}</div>
</x-panel>
