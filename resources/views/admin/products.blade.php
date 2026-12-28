@use(App\Enums\ApprovalStatus)
<x-panel title="Ürünler">
    @forelse ($products as $product)
        <article class="card row">
            <div class="row" style="flex:1 1 300px;justify-content:flex-start;flex-wrap:nowrap;align-items:flex-start">
                <img class="thumb" src="{{ $product->thumbUrl() }}" alt="">
                <div><strong>{{ $product->name }}</strong> <x-status :status="$product->status" />
                    <div class="muted small">{{ $product->seller->store_name }} · {{ $product->category->name }} · <x-price :variant="$product->cardVariant()" /></div>
                    <div class="small">{{ Str::limit($product->description, 160) }}</div></div>
            </div>
            <x-decision :action="route('admin.products.decide', $product)" :approve="$product->status === ApprovalStatus::Approved ? null : 'Onayla'" :reject="$product->status === ApprovalStatus::Rejected ? null : ($product->status === ApprovalStatus::Approved ? 'Yayından kaldır' : 'Reddet')" />
        </article>
    @empty
        <p>Ürün yok.</p>
    @endforelse
    <div class="pager">{{ $products->links() }}</div>
</x-panel>
