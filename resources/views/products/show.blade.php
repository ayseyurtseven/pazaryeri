
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} | ARMA</title>
    @vite(['resources/css/app.css'])
    <style>
        body{background:#f5f0e9;color:#421c20;font-family:Georgia,serif;margin:0}
        header{background:#421c20;padding:22px 7%;display:flex;justify-content:space-between}
        header a{color:white;text-decoration:none}
        main{max-width:1100px;margin:50px auto;padding:20px}
        .product{display:grid;grid-template-columns:1fr 1fr;gap:50px;background:white;padding:35px;border-radius:14px}
        .image{width:100%;height:440px;object-fit:cover;border-radius:10px}
        .category{color:#a17b6c;letter-spacing:2px}
        h1{font-size:38px}
        .price{font-size:30px;color:#783d3b;margin:25px 0}
        .description{line-height:1.8;color:#705e58}
        button{padding:14px 22px;border:0;border-radius:7px;background:#421c20;color:white;cursor:pointer;font-family:inherit;font-size:15px}
        .favorite{background:#eee3df;color:#421c20;margin-left:8px}
        .quantity{padding:12px;width:65px;border:1px solid #ddd;margin-right:10px}
        .message{padding:12px;background:#e8eee4;margin-bottom:15px}
        .error{background:#f5dddd}
        @media(max-width:700px){.product{grid-template-columns:1fr;padding:18px;gap:25px}.image{height:300px}h1{font-size:29px}}
    </style>
</head>
<body>

<header>
    <a href="{{ route('home') }}">← ARMA</a>
    <a href="{{ route('cart.index') }}">Sepetim</a>
</header>

<main>
    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="message error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="product">
        <div>
            @php
                $category = mb_strtolower($product->category?->name ?? '', 'UTF-8');

                $images = [
                    'giyim' => 'photo-1529139574466-a303027c1d8b',
                    'ayakkabı' => 'photo-1542291026-7eec264c27ff',
                    'çanta' => 'photo-1584917865442-de89df76afd3',
                    'takı' => 'photo-1515562141207-7a88fb7ce338',
                    'saat' => 'photo-1523275335684-37898b6baf30',
                    'aksesuar' => 'photo-1508296695146-257a814070b4',
                    'kozmetik' => 'photo-1596462502278-27bfdc403348',
                    'parfüm' => 'photo-1541643600914-78b084683601',
                    'elektronik' => 'photo-1505740420928-5e560c06d30e',
                    'ev dekorasyonu' => 'photo-1616486338812-3dadae4b4ace',
                    'mutfak' => 'photo-1556911220-bff31c812dba',
                    'kitap' => 'photo-1544947950-fa07a98d237f',
                    'spor' => 'photo-1517836357463-d25dfeac3438',
                    'oyuncak' => 'photo-1596461404969-9ae70f2830c1',
                ];

                $photo = $images[$category] ?? 'photo-1490312278390-ab64016e0aa9';

                $imageUrl = $product->image_path
                    ? asset('storage/' . $product->image_path)
                    : 'https://images.unsplash.com/' . $photo . '?auto=format&fit=crop&w=900&q=85';
            @endphp

            <img class="image" src="{{ $imageUrl }}" alt="{{ $product->name }}">
        </div>

        <div>
            <div class="category">{{ $product->category?->name ?? 'ARMA' }}</div>
            <h1>{{ $product->name }}</h1>

            <div class="price">
                @if($variant)
                    ₺{{ number_format((float) ($variant->discount_price ?? $variant->price), 2, ',', '.') }}
                @else
                    Fiyat belirtilmedi
                @endif
            </div>

            <p class="description">
                {{ $product->description ?: 'ARMA koleksiyonundan özenle seçilmiş bu ürünü keşfet. Şıklığı ve zarafeti bir arada yaşa.' }}
            </p>

            @if($variant)
                <p>Stok: {{ $variant->stock }}</p>
            @endif

            <p>Satıcı: <a href="{{ route('stores.show', $product->seller?->slug ?? '') }}">{{ $product->seller?->store_name ?? 'ARMA Mağazası' }}</a></p>
            @if($product->reviews->isNotEmpty())<section style="margin:22px 0"><h3>Müşteri yorumları</h3>@foreach($product->reviews as $review)<p><strong>{{ $review->user?->name }}</strong> · {{ $review->rating }}/5<br>{{ $review->comment }}</p>@endforeach</section>@endif

            @auth
                @if($variant && $variant->stock > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="variant_id" value="{{ $variant->id }}">
                        <input class="quantity" type="number" name="quantity" value="1" min="1" max="{{ min(20, $variant->stock) }}">
                        <button type="submit">Sepete Ekle 🛍</button>
                    </form>
                @else
                    <p>Bu ürün şu anda stokta bulunmuyor.</p>
                @endif

                <form action="{{ route('favorites.toggle', $product->id) }}" method="POST" style="margin-top:15px">
                    @csrf
                    <button type="submit" class="favorite">♡ Favorilerime Ekle</button>
                </form>
            @else
                <p>Sepete eklemek ve favorilerine kaydetmek için giriş yapmalısın.</p>
                <a href="{{ route('login') }}">Giriş Yap</a>
            @endauth

        </div>
    </div>
</main>

</body>
</html>
