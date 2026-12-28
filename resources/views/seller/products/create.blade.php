
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ARMA | Yeni Ürün Ekle</title>
    @vite(['resources/css/app.css'])

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f5f0e9;
            color: #421c20;
            font-family: 'Cormorant Garamond', Georgia, serif;
        }

        .seller-page {
            max-width: 850px;
            margin: 55px auto;
            padding: 0 22px;
        }

        .back-link {
            color: #783d3b;
            text-decoration: none;
            font-size: 17px;
        }

        .form-card {
            margin-top: 30px;
            padding: 40px;
            background: #fffdf9;
            border: 1px solid #e8ded4;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(66, 28, 32, .07);
        }

        .eyebrow {
            color: #a47b6b;
            letter-spacing: 3px;
            font-size: 13px;
            text-transform: uppercase;
        }

        h1 {
            font-size: 38px;
            font-weight: 500;
            margin: 10px 0;
        }

        .subtitle {
            color: #8b7770;
            font-size: 17px;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            font-size: 17px;
            margin-bottom: 9px;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dfd2c8;
            border-radius: 7px;
            background: #fff;
            color: #421c20;
            font: 16px Georgia, serif;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #783d3b;
            box-shadow: 0 0 0 3px rgba(120, 61, 59, .09);
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .image-upload {
            border: 1px dashed #b58a72;
            border-radius: 9px;
            padding: 24px;
            background: #faf6f1;
        }

        .image-upload input {
            border: none;
            padding: 8px 0;
            background: transparent;
        }

        #imagePreview {
            display: none;
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 9px;
            margin-top: 15px;
        }

        .submit-button {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 7px;
            background: #421c20;
            color: white;
            font-size: 18px;
            font-family: Georgia, serif;
            cursor: pointer;
            transition: .2s;
        }

        .submit-button:hover {
            background: #783d3b;
        }

        .notice {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
            background: #edf5ec;
            color: #315d35;
        }

        .errors {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
            background: #fbeaea;
            color: #a12b2b;
        }

        .small-note {
            color: #967f73;
            font-size: 14px;
            margin-top: 8px;
        }

        @media (max-width: 600px) {
            .form-card { padding: 24px 18px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            h1 { font-size: 30px; }
            .seller-page { margin: 30px auto; }
        }
    </style>
</head>

<body>
    <main class="seller-page">

        <a href="{{ route('seller.dashboard') }}" class="back-link">← Satıcı paneline dön</a>

        <div class="form-card">

            <div class="eyebrow">ARMA · Satıcı Paneli</div>
            <h1>Yeni Ürün Ekle</h1>
            <p class="subtitle">Ürününü mağazana ekle ve yeni müşterilerle buluştur.</p>

            @if (session('success'))
                <div class="notice">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="errors">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('seller.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label for="name">Ürün adı *</label>
                    <input id="name" type="text" name="name"
                           value="{{ old('name') }}"
                           placeholder="Örn. Zarif Gold Kolye" required>
                </div>

                <div class="form-group">
                    <label for="description">Ürün açıklaması</label>
                    <textarea id="description" name="description"
                              placeholder="Ürünün özelliklerini anlat...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="category_id">Kategori *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Kategori seçiniz</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Fiyat (₺) *</label>
                        <input id="price" type="number" name="price"
                               min="0" step="0.01"
                               value="{{ old('price') }}"
                               placeholder="250.00" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stok adedi *</label>
                        <input id="stock" type="number" name="stock"
                               min="0" value="{{ old('stock', 1) }}"
                               placeholder="10" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="image">Ürün fotoğrafı</label>

                    <div class="image-upload">
                        <input id="image" type="file" name="image"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                        <p class="small-note">
                            JPG, PNG veya WEBP formatı. En fazla 2 MB.
                        </p>

                        <img id="imagePreview" alt="Ürün fotoğrafı önizlemesi">
                    </div>
                </div>

                <button type="submit" class="submit-button">
                    Ürünü Kaydet →
                </button>

                <p class="small-note" style="text-align:center;">
                    Eklediğin ürün admin onayından sonra yayınlanacaktır.
                </p>

            </form>
        </div>
    </main>

    <script>
        const imageInput = document.getElementById('image');
        const preview = document.getElementById('imagePreview');

        imageInput.addEventListener('change', function () {
            const file = this.files[0];

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        });
    </script>
</body>
</html>
