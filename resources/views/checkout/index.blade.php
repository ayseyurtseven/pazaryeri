@php($selected = old('address_id', $addresses->first()?->id ?? 'new'))
<x-shop title="Ödeme">
    <div class="site-container page">
        <h1>Ödeme</h1>
        <form method="POST" action="{{ route('checkout.place') }}" class="split" x-data="{ address: @js((string) $selected), sending: false }" x-on:submit="sending = true">
            @csrf
            <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">
            <div>
                <section class="card">
                    <h2>Teslimat</h2>
                    <div class="form-grid">
                        <label class="field"><span>Ad soyad</span><input class="input" name="full_name" value="{{ old('full_name', auth()->user()->name) }}" autocomplete="name" required></label>
                        <label class="field"><span>Telefon</span><input class="input" type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}" autocomplete="tel" required></label>
                    </div>
                    @foreach ($addresses as $address)
                        <label class="check">
                            <input type="radio" name="address_id" value="{{ $address->id }}" x-model="address" @checked((string) $selected === (string) $address->id)>
                            <span><strong>{{ $address->title }}</strong><br>{{ $address->full_address }}, {{ $address->district }} / {{ $address->city }}</span>
                        </label>
                    @endforeach
                    <label class="check"><input type="radio" name="address_id" value="new" x-model="address" @checked($selected === 'new')><span>Yeni adres gir</span></label>
                    <div x-show="address === 'new'" @if ($selected !== 'new') style="display:none" @endif>
                        <x-address-fields required="address === 'new'" />
                        <label class="check"><input type="checkbox" name="save_address" value="1" checked><span>Bu adresi kaydet</span></label>
                    </div>
                </section>
                <section class="card">
                    <h2>Ödeme yöntemi</h2>
                    @if ($hostedPayment)
                        <p>Kartla ödeme (iyzico). Sonraki adımda iyzico'nun güvenli sayfasına yönlendirilirsin; bankan SMS koduyla onay ister (3D Secure). Kart bilgilerin bu siteye gelmez.</p>
                        @if (str_contains(config('services.iyzico.base_url'), 'sandbox'))
                            <p class="muted">Test ortamı: gerçek para çekilmez, gerçek kartını kullanma.</p>
                        @endif
                    @else
                    <p class="muted">Demo ödeme: gerçek para çekilmez, kart bilgisi istenmez.</p>
                    <label class="check"><input type="radio" name="demo_card" value="success" checked><span>Test kartı (ödeme başarılı olur)</span></label>
                    <label class="check"><input type="radio" name="demo_card" value="fail"><span>Test kartı (banka reddeder)</span></label>
                    @endif
                </section>
            </div>
            <aside class="card stack">
                <h2>Sipariş özeti</h2>
                @foreach ($groups as $items)
                    <div class="line">
                        <strong>{{ $items->first()->product->seller->store_name }}</strong>
                        @foreach ($items as $item)
                            <div class="row small"><span>{{ $item->product->name }} ({{ $item->variant->label() }}) × {{ $item->quantity }}</span></div>
                        @endforeach
                    </div>
                @endforeach
                <div class="line"></div>
                <x-totals :totals="$totals" :coupon="$coupon" />
                <details class="line">
                    <summary style="cursor:pointer">Mesafeli satış sözleşmesi</summary>
                    <p class="small">Bu metin eğitim amaçlı bir örnektir ve hukuki geçerliliği yoktur. Alıcı, ürünleri teslim aldıktan sonra {{ config('marketplace.return_window_days') }} gün içinde iade talebi açabilir. Ürünleri ilgili satıcı gönderir.</p>
                </details>
                <label class="check"><input type="checkbox" name="contract" value="1" required><span>Mesafeli satış sözleşmesini okudum, onaylıyorum.</span></label>
                <button class="primary-button" style="width:100%" type="submit" x-bind:disabled="sending">{{ $hostedPayment ? 'Ödemeye geç' : 'Siparişi tamamla' }}</button>
            </aside>
        </form>
    </div>
</x-shop>
