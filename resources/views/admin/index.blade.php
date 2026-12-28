@use(App\Support\Money)
<x-panel title="Yönetim paneli">
    <div class="stats">
        <div class="card">Ödenmiş ciro<strong>{{ Money::format($stats['revenue']) }}</strong></div>
        <div class="card">Bugünkü ciro<strong>{{ Money::format($stats['todayRevenue']) }}</strong></div>
        <div class="card">Ödenmiş sipariş<strong>{{ $stats['orders'] }}</strong></div>
        <div class="card">Komisyon geliri<strong>{{ Money::format($stats['commission']) }}</strong></div>
        <div class="card">İade edilen<strong>{{ Money::format($stats['refunded']) }}</strong></div>
        <div class="card">Yeni üye (7 gün)<strong>{{ $stats['newUsers'] }}</strong></div>
    </div>
    <div class="stats">
        <a class="card" href="{{ route('admin.sellers') }}">Bekleyen satıcı<strong>{{ $waiting['sellers'] }}</strong></a>
        <a class="card" href="{{ route('admin.products') }}">Bekleyen ürün<strong>{{ $waiting['products'] }}</strong></a>
        <a class="card" href="{{ route('admin.reviews') }}">Bekleyen yorum<strong>{{ $waiting['reviews'] }}</strong></a>
    </div>
    <section class="card">
        <h2>Son 30 günün cirosu</h2>
        @php($max = max(1, $daily->max('revenue')))
        <div class="bars" role="img" aria-label="Son 30 günün günlük cirosu, en yüksek gün {{ Money::format($max) }}">
            @foreach ($daily as $row)
                <div style="height:{{ round($row['revenue'] / $max * 100, 1) }}%" title="{{ \Carbon\Carbon::parse($row['day'])->format('d.m') }}: {{ Money::format($row['revenue']) }}, {{ $row['orders'] }} sipariş"></div>
            @endforeach
        </div>
        <div class="row small muted"><span>{{ \Carbon\Carbon::parse($daily->first()['day'])->format('d.m') }}</span><span>En yüksek gün: {{ Money::format($daily->max('revenue')) }}</span><span>{{ \Carbon\Carbon::parse($daily->last()['day'])->format('d.m') }}</span></div>
    </section>
    <section class="card">
        <h2>En çok satan 10 ürün</h2>
        <div class="table-wrap"><table class="table">
            <thead><tr><th>Ürün</th><th class="num">Adet</th><th class="num">Tutar</th></tr></thead>
            <tbody>@foreach ($topProducts as $row)<tr><td>{{ $row->name }}</td><td class="num">{{ $row->sold }}</td><td class="num">{{ Money::format($row->revenue) }}</td></tr>@endforeach</tbody>
        </table></div>
    </section>
</x-panel>
