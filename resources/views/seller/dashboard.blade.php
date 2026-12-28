@use(App\Support\Money)
<x-panel :title="$seller->store_name" area="seller">
    <div class="stats">
        @foreach (['Ciro (teslim edilen)' => $earnings['gross'], 'Komisyon kesintisi' => $earnings['commission'], 'Net kazanç' => $earnings['net'], 'Teslim bekleyen (net)' => $earnings['waiting']] as $label => $value)
            <div class="card">{{ $label }}<strong>{{ Money::format(Money::toDecimal($value)) }}</strong></div>
        @endforeach
    </div>
    <div class="stats">
        <a class="card" href="{{ route('seller.products.index') }}">Ürün<strong>{{ $counts['products'] }}</strong></a>
        <a class="card" href="{{ route('seller.products.index') }}">Onay bekleyen<strong>{{ $counts['pending'] }}</strong></a>
        <a class="card" href="{{ route('seller.products.index') }}">Stoğu azalan<strong>{{ $counts['lowStock'] }}</strong></a>
    </div>
    <p><a class="primary-button" href="{{ route('seller.products.create') }}">Yeni ürün ekle</a></p>
    <section class="card">
        <h2>Aylık kazanç</h2>
        <div class="table-wrap"><table class="table">
            <thead><tr><th>Ay</th><th class="num">Ciro</th><th class="num">Komisyon</th><th class="num">Net</th><th>Ödeme</th></tr></thead>
            <tbody>
                @forelse ($earnings['months'] as $month => $row)
                    @php($payout = $payouts->firstWhere('period', $month))
                    <tr><td>{{ $month }}</td><td class="num">{{ Money::format(Money::toDecimal($row['gross'])) }}</td><td class="num">{{ Money::format(Money::toDecimal($row['commission'])) }}</td><td class="num">{{ Money::format(Money::toDecimal($row['net'])) }}</td>
                        <td>{{ $payout?->paid_at ? $payout->paid_at->format('d.m.Y').' ödendi' : 'Bekliyor' }}</td></tr>
                @empty
                    <tr><td colspan="5">Teslim edilen siparişin olunca burada görünür.</td></tr>
                @endforelse
            </tbody>
        </table></div>
        <p class="muted small">Ciroya kargo ücreti dahildir. Kupon indirimlerini platform karşılar.</p>
    </section>
</x-panel>
