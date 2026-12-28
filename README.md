# ARMA — Çok Satıcılı E-Ticaret Pazaryeri

ARMA, Laravel 13, PHP 8.3+, MySQL ve Blade/Livewire altyapısıyla hazırlanmış eğitim amaçlı çok satıcılı pazaryeri projesidir. Demo ödeme akışı gerçek tahsilat yapmaz.

## Gereksinimler

- PHP 8.3 veya üzeri
- Composer
- Node.js LTS ve npm
- MySQL 8 (testlerde SQLite kullanılabilir)

## Kurulum

1. Depoyu klonlayın ve proje klasörüne girin.
2. `composer install`
3. `npm install`
4. `.env.example` dosyasını `.env` olarak kopyalayın ve MySQL bağlantısını düzenleyin.
5. `php artisan key:generate`
6. `php artisan migrate --seed`
7. `php artisan storage:link`
8. Bir terminalde `php artisan serve`, diğerinde `npm run dev` çalıştırın.
9. `http://127.0.0.1:8000` adresini açın.

> Var olan veritabanını sıfırlamak için `migrate:fresh` kullanmayın; bu komut mevcut verileri siler. Geliştirme ortamında ilk kurulum için `migrate --seed` kullanın.

## Demo hesapları

Tüm demo hesaplarının parolası: `Password123!`

- Yönetici: `admin@example.com`
- Satıcı: `satici1@example.com` (diğerleri `satici2`–`satici5`)
- Müşteri: `musteri1@example.com` (diğerleri `musteri2`–`musteri20`)

Demo hesaplarını gerçek sistemde kullanmayın; yayın öncesi parolaları ve seeder verilerini değiştirin.

## Modüller

- Üyelik, giriş, e-posta doğrulama ve parola sıfırlama (Laravel Fortify)
- Müşteri, satıcı ve yönetici rol ayrımı
- Ürün kataloğu, kategori/marka/fiyat filtreleri, sıralama ve mağaza sayfası
- Ürün detayları, sepet, favoriler ve adres defteri
- Demo checkout, ana sipariş + satıcı başına alt sipariş, stok düşümü ve çift gönderim koruması
- Satıcı siparişleri, kargo firması/takip numarası ve durum geçişleri
- Teslim edilen ürün için iade talebi ve satın alınan ürün için yorum
- Yönetici ürün onayı ve satış raporları
- JSON REST API v1 — uç noktalar `docs/api.md` içinde

## Test ve kalite

- `php artisan test`
- `vendor/bin/pint --test`
- `vendor/bin/pint`

Bu kaynak paketi hazırlanırken PHP sözdizimi kontrolleri çalıştırılmıştır. Tam Laravel test paketi, Composer bağımlılıkları bu çalışma ortamında kurulu olmadığı için burada çalıştırılamamıştır. Teslim öncesi yerel ortamda yukarıdaki test ve kalite komutlarını çalıştırın.

## Güvenlik notları

- `.env`, API anahtarları ve kişisel veriler Git'e eklenmemelidir.
- `APP_DEBUG=false` ve HTTPS, yalnızca production ortamında ayarlanmalıdır.
- Demo ödeme sağlayıcısı gerçek para tahsil etmez. Gerçek ödeme entegrasyonu etkinleştirilmemiştir.
- Gerçek kargo, e-posta sunucusu, iyzico sandbox anahtarları ve canlı sunucu bilgileri ekip/öğretim görevlisi tarafından sağlanmalıdır.

## Proje belgeleri

- `docs/er-diagram.md` — veritabanı ilişkileri
- `docs/wireframe.md` — arayüz taslakları
- `docs/api.md` — REST API v1
