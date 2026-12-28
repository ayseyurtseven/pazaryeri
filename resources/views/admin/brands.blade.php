<x-panel title="Markalar">
    <form class="card" method="POST" action="{{ route('admin.brands.store') }}">@csrf<label class="field"><span>Yeni marka</span><input class="input" name="name" maxlength="80" required></label><button class="primary-button">Ekle</button></form>
    @foreach ($brands as $brand)
        <x-crud-row :label="$brand->name.' · '.$brand->products_count.' ürün'" :update="route('admin.brands.update', $brand)" :destroy="route('admin.brands.destroy', $brand)">
            <label class="field"><span>Ad</span><input class="input" name="name" value="{{ $brand->name }}" maxlength="80" required></label>
        </x-crud-row>
    @endforeach
</x-panel>
