# ARMA REST API v1

Adres: `/api/v1` · Sınır: dakikada 60 istek, giriş için dakikada 10 · Hatalar: `{ "message": "..." }`, doğrulama hatalarında ayrıca `errors`.

## Herkese açık

| İstek | Açıklama |
|---|---|
| `GET /products` | Ürünler. Filtreler: `q, kategori, marka, min, max, renk, beden, puan, sirala, per_page (1-50), page` |
| `GET /products/{slug}` | Ürün detayı |
| `GET /categories` | Kategori ağacı |
| `POST /auth/login` | `{ "email", "password" }` gönderilir, `token` döner |

`sirala`: `yeni`, `fiyat-artan`, `fiyat-azalan`, `cok-degerlendirilen`

## Token isteyenler

Başlık: `Authorization: Bearer TOKEN`

| İstek | Açıklama |
|---|---|
| `GET /auth/me` | Hesap bilgisi |
| `POST /auth/logout` | Token'ı iptal eder |
| `GET /cart` | Sepet ve toplamlar |
| `POST /cart` | `{ "variant_id", "quantity" }` |
| `PATCH /cart/{id}` | `{ "quantity" }` |
| `DELETE /cart/{id}` | Satırı siler |
| `GET /orders` | Siparişler |
| `GET /orders/{order_number}` | Sipariş detayı |

Kimlik doğrulama Laravel Sanctum ile yapılır. Token'lar 30 gün geçerlidir ve veritabanında yalnızca özeti saklanır.

Postman: `docs/arma.postman_collection.json` dosyasını içe aktarın. "Giriş" isteği token'ı kendisi kaydeder.
