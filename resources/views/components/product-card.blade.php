@props(['product'])
<article class="product-card">
    <a class="product-image" href="{{ route('products.show', $product->slug) }}">
        @if ($product->cardVariant()?->discount_price)
            <span class="product-tag">İNDİRİM</span>
        @endif
        <img src="{{ $product->thumbUrl() }}" alt="{{ $product->name }}" loading="lazy">
    </a>
    <div class="product-info">
        <div class="product-category">{{ $product->category->name }}</div>
        <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
        <x-stars :rating="$product->rating" :count="$product->review_count" />
        <div class="product-footer">
            <span class="product-price"><x-price :variant="$product->cardVariant()" /></span>
        </div>
    </div>
</article>
