@php
    $rows = old('variants', $product->exists
        ? $product->variants->map(fn ($variant) => $variant->only(['id', 'color', 'size', 'price', 'discount_price', 'stock']))->values()->all()
        : [['color' => '', 'size' => '', 'price' => '', 'discount_price' => '', 'stock' => '']]);
@endphp
<x-panel :title="$product->exists ? 'Ürünü düzenle' : 'Yeni ürün'" area="seller">
    <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('seller.products.update', $product) : route('seller.products.store') }}">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <section class="card">
            <label class="field"><span>Ürün adı</span><input class="input" name="name" value="{{ old('name', $product->name) }}" minlength="3" maxlength="200" required></label>
            <div class="form-grid">
                <label class="field"><span>Kategori</span>
                    <select class="input" name="category_id" required>
                        <option value="">Seç</option>
                        @foreach ($categories as $category)
                            <optgroup label="{{ $category->name }}">
                                @foreach ([$category, ...$category->children] as $option)
                                    <option value="{{ $option->id }}" @selected((int) old('category_id', $product->category_id) === $option->id)>{{ $option->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </label>
                <label class="field"><span>Marka</span>
                    <select class="input" name="brand_id">
                        <option value="">Markasız</option>
                        @foreach ($brands as $brand) <option value="{{ $brand->id }}" @selected((int) old('brand_id', $product->brand_id) === $brand->id)>{{ $brand->name }}</option> @endforeach
                    </select>
                </label>
            </div>
            <label class="field"><span>Açıklama</span><textarea class="input" name="description" rows="5" maxlength="5000">{{ old('description', $product->description) }}</textarea></label>
        </section>

        <section class="card" x-data="{ rows: @js(array_values($rows)) }">
            <h2>Varyantlar, fiyat ve stok</h2>
            <p class="muted small">Tek seçenekli üründe renk ve bedeni boş bırak.</p>
            <template x-for="(row, index) in rows" :key="index">
                <div class="line">
                    <input type="hidden" x-bind:name="`variants[${index}][id]`" x-bind:value="row.id ?? ''" x-bind:disabled="!row.id">
                    <div class="form-grid" style="grid-template-columns:repeat(auto-fit,minmax(115px,1fr))">
                        <label class="field"><span>Renk</span><input class="input" x-bind:name="`variants[${index}][color]`" x-model="row.color"></label>
                        <label class="field"><span>Beden</span><input class="input" x-bind:name="`variants[${index}][size]`" x-model="row.size"></label>
                        <label class="field"><span>Fiyat ₺</span><input class="input" type="number" step="0.01" min="0.01" x-bind:name="`variants[${index}][price]`" x-model="row.price" required></label>
                        <label class="field"><span>İndirimli ₺</span><input class="input" type="number" step="0.01" min="0.01" x-bind:name="`variants[${index}][discount_price]`" x-model="row.discount_price"></label>
                        <label class="field"><span>Stok</span><input class="input" type="number" min="0" x-bind:name="`variants[${index}][stock]`" x-model="row.stock" required></label>
                    </div>
                    <button type="button" class="ghost-button danger" x-show="rows.length > 1" x-on:click="rows.splice(index, 1)">Varyantı sil</button>
                </div>
            </template>
            <p class="line"><button type="button" class="ghost-button" x-on:click="rows.push({ color: '', size: '', price: rows.at(-1)?.price ?? '', discount_price: '', stock: '' })">Varyant ekle</button></p>
        </section>

        <section class="card">
            <h2>Görseller</h2>
            @if ($product->exists && $product->getMedia('images')->isNotEmpty())
                <div class="options">
                    @foreach ($product->getMedia('images') as $media)
                        <label style="text-align:center"><img class="thumb" src="{{ $media->getUrl() }}" alt=""><br><input type="checkbox" name="remove_media[]" value="{{ $media->id }}"> Sil</label>
                    @endforeach
                </div>
            @endif
            <label class="field"><span>Görsel ekle (en fazla 8, her biri 4 MB: JPG, PNG, WebP)</span><input class="input" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple></label>
        </section>
        @if ($product->exists) <p class="muted small">Ad, açıklama, kategori, marka veya görsel değişirse ürün yeniden yönetici onayına gider. Yalnızca fiyat ve stok değişirse yayında kalır.</p> @endif
        <button class="primary-button">{{ $product->exists ? 'Kaydet' : 'Ürünü onaya gönder' }}</button>
    </form>
</x-panel>
