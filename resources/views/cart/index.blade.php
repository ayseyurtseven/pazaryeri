@use(App\Support\Money)
<x-shop title="Sepetim">
    <div class="site-container page">
        <h1>Sepetim</h1>
        @if ($groups->isEmpty())
            <p>Sepetin boş.</p>
            <a class="primary-button" href="{{ route('catalog.index') }}">Alışverişe başla</a>
        @else
            <div class="split">
                <div>
                    @foreach ($groups as $sellerId => $items)
                        <section class="card">
                            <div class="row">
                                <h2 style="margin:0"><a href="{{ route('stores.show', $items->first()->product->seller->slug) }}">{{ $items->first()->product->seller->store_name }}</a></h2>
                                <span class="muted small">Kargo: {{ $totals->shippings[$sellerId] ? Money::format(Money::toDecimal($totals->shippings[$sellerId])) : 'Ücretsiz' }}</span>
                            </div>
                            @foreach ($items as $item)
                                <div class="row line">
                                    <div class="row" style="flex:1 1 220px;justify-content:flex-start;flex-wrap:nowrap">
                                        <img class="thumb" src="{{ $item->product->thumbUrl() }}" alt="">
                                        <div>
                                            <a href="{{ route('products.show', $item->product->slug) }}"><strong>{{ $item->product->name }}</strong></a>
                                            <div class="muted small">{{ $item->variant->label() }} · <x-price :variant="$item->variant" /></div>
                                            @if ($item->variant->stock < $item->quantity) <span class="badge bad">Stokta {{ $item->variant->stock }} adet kaldı</span> @endif
                                        </div>
                                    </div>
                                    <form class="row" action="{{ route('cart.update', $item) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input class="input" style="width:76px" type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max(1, min(20, $item->variant->stock)) }}" aria-label="{{ $item->product->name }} adedi">
                                        <button class="ghost-button" type="submit">Güncelle</button>
                                    </form>
                                    <form action="{{ route('cart.remove', $item) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="ghost-button danger" type="submit">Sil</button>
                                    </form>
                                </div>
                            @endforeach
                        </section>
                    @endforeach
                </div>

                <aside class="card stack">
                    <h2>Özet</h2>
                    <x-totals :totals="$totals" :coupon="$coupon" />
                    @if ($coupon)
                        <form class="row line" action="{{ route('cart.coupon.remove') }}" method="POST">
                            @csrf @method('DELETE')
                            <span class="badge ok">{{ $coupon->code }} uygulandı</span>
                            <button class="ghost-button" type="submit">Kaldır</button>
                        </form>
                    @else
                        <form class="line" action="{{ route('cart.coupon.apply') }}" method="POST">
                            @csrf
                            <label class="field"><span>Kupon kodu</span><input class="input" name="code" value="{{ old('code') }}" required></label>
                            <button class="ghost-button" type="submit">Kuponu uygula</button>
                        </form>
                    @endif
                    <a class="primary-button" style="width:100%" href="{{ route('checkout.index') }}">Ödemeye geç</a>
                    @guest <p class="muted small">Ödeme için giriş yapman gerekir. Sepetin korunur.</p> @endguest
                </aside>
            </div>
        @endif
    </div>
</x-shop>
