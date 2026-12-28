@props(['variant'])
@if ($variant)
    @if ($variant->discount_price)
        <span class="old-price">{{ \App\Support\Money::format($variant->price) }}</span>
    @endif
    {{ \App\Support\Money::format($variant->finalPrice()) }}
@else
    Stokta yok
@endif
