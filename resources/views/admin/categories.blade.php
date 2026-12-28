<x-panel title="Kategoriler">
    <form class="card" method="POST" action="{{ route('admin.categories.store') }}">@csrf<h2>Yeni kategori</h2><x-category-fields :categories="$categories" /><button class="primary-button">Ekle</button></form>
    @foreach ($categories as $category)
        @foreach ([$category, ...$category->children] as $item)
            <x-crud-row :label="($item->parent_id ? '— ' : '').$item->name.' · %'.(float) $item->commission_rate.' komisyon · '.$item->products_count.' ürün'" :update="route('admin.categories.update', $item)" :destroy="route('admin.categories.destroy', $item)">
                <x-category-fields :category="$item" :categories="$categories" />
            </x-crud-row>
        @endforeach
    @endforeach
</x-panel>
