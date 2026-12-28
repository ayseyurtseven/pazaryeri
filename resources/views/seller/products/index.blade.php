<x-panel title="Ürünlerim" area="seller">
    <p><a class="primary-button" href="{{ route('seller.products.create') }}">Yeni ürün ekle</a></p>
    @forelse ($products as $product)
        <article class="card row">
            <div class="row" style="flex:1 1 260px;justify-content:flex-start;flex-wrap:nowrap">
                <img class="thumb" src="{{ $product->thumbUrl() }}" alt="">
                <div>
                    <strong>{{ $product->name }}</strong>
                    <div class="muted small">{{ $product->category->name }} · <x-price :variant="$product->cardVariant()" /> · Stok: {{ $product->variants->sum('stock') }}</div>
                    <x-status :status="$product->status" /> @unless ($product->is_active) <span class="badge bad">Pasif</span> @endunless
                </div>
            </div>
            <div class="row">
                <a class="ghost-button" href="{{ route('seller.products.edit', $product) }}">Düzenle</a>
                <form method="POST" action="{{ route('seller.products.toggle', $product) }}">@csrf<button class="ghost-button">{{ $product->is_active ? 'Pasif yap' : 'Aktif yap' }}</button></form>
                <form method="POST" action="{{ route('seller.products.destroy', $product) }}" onsubmit="return confirm('Ürün silinsin mi?')">@csrf @method('DELETE')<button class="ghost-button danger">Sil</button></form>
            </div>
        </article>
    @empty
        <p>Henüz ürün eklemedin.</p>
    @endforelse
    <div class="pager">{{ $products->links() }}</div>
</x-panel>
