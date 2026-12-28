@props(['totals', 'coupon' => null])
@use(App\Support\Money)
<div class="row"><span>Ara toplam</span><span>{{ Money::format(Money::toDecimal($totals->subtotal)) }}</span></div>
<div class="row"><span>Kargo</span><span>{{ $totals->shipping ? Money::format(Money::toDecimal($totals->shipping)) : 'Ücretsiz' }}</span></div>
@if ($totals->discount)
    <div class="row"><span>İndirim ({{ $coupon?->code }})</span><span>-{{ Money::format(Money::toDecimal($totals->discount)) }}</span></div>
@endif
<div class="row line" style="font-size:23px;font-weight:700"><span>Toplam</span><span>{{ Money::format(Money::toDecimal($totals->total)) }}</span></div>
