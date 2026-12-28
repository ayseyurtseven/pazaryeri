<x-panel title="Kuponlar">
    <form class="card" method="POST" action="{{ route('admin.coupons.store') }}">@csrf<h2>Yeni kupon</h2><x-coupon-fields /><button class="primary-button">Ekle</button></form>
    @foreach ($coupons as $coupon)
        <x-crud-row :label="$coupon->code.' · '.($coupon->type === 'percentage' ? '%'.(float) $coupon->value : \App\Support\Money::format($coupon->value)).' · '.$coupon->used_count.($coupon->usage_limit ? '/'.$coupon->usage_limit : '').' kullanım'.($coupon->is_active ? '' : ' · pasif')" :update="route('admin.coupons.update', $coupon)" :destroy="route('admin.coupons.destroy', $coupon)">
            <x-coupon-fields :coupon="$coupon" />
        </x-crud-row>
    @endforeach
</x-panel>
