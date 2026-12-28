# ARMA – Çok Satıcılı E-Ticaret Pazaryeri

ARMA, Laravel 13 ile geliştirilmiş eğitim amaçlı bir pazaryeri web uygulamasıdır. Türkçe arayüz, müşteri/satıcı/yönetici rolleri ve demo sipariş akışı içerir. Gerçek ödeme veya gerçek para tahsilatı yapılmaz.

## Özellikler

- Ürünleri ve kategorileri görüntüleme, ürün arama ve ürün detay sayfası
- Üyelik ve oturum açma
- Sepete ürün ekleme, miktar güncelleme ve sepetten çıkarma
- Favorilere ürün ekleme ve çıkarma
- Demo teslimat formu ve sipariş oluşturma
- Sipariş geçmişi ve sipariş detayları
- Satıcı paneli: ürün ekleme, görsel yükleme ve ürün durumunu takip etme
- Yönetici paneli: bekleyen ürünleri onaylama veya reddetme
- Stok kontrolü ve sipariş sırasında stok düşürme

## Kurulum

1. PHP 8.3+, Composer, Node.js ve MySQL kurulu olmalıdır.
2. Proje klasöründe `composer install` ve `npm install` çalıştırın.
3. `.env.example` dosyasını `.env` olarak kopyalayın ve veritabanı bilgilerinizi girin.
4. `php artisan key:generate` çalıştırın.
5. `php artisan migrate` çalıştırın.
6. Demo verileri henüz eklenmediyse `php artisan db:seed --class=MarketplaceSeeder` çalıştırın. Bu seeder mevcut kayıtların üzerine yazmak için tasarlanmamıştır; daha önce çalıştırıldıysa tekrar çalıştırmayın.
7. `php artisan storage:link` çalıştırın.
8. İki ayrı terminalde `php artisan serve` ve `npm run dev` çalıştırın.
9. Tarayıcıdan `http://127.0.0.1:8000` adresini açın.

## Demo hesapları

Tüm demo hesaplarının örnek parolası: `Password123!`

- Yönetici: `admin@example.com`
- Satıcı: `satici1@example.com` (satici2–satici5 hesapları da oluşturulur)
- Müşteri: `musteri1@example.com` (musteri2–musteri20 hesapları da oluşturulur)

## Demo akışları

**Müşteri:** kayıt/giriş → ürün inceleme → sepete ekleme → favorileme → teslimat bilgisi → demo sipariş → siparişlerim.

**Satıcı:** satıcı hesabıyla giriş → Hesabım/Satıcı Paneli → Yeni Ürün Ekle → ürün admin onayına düşer.

**Yönetici:** admin hesabıyla giriş → Hesabım/Yönetim Paneli → bekleyen ürünü onayla veya reddet.

> Ödeme ekranı yalnızca proje demosudur. Kart bilgisi istenmez ve gerçek ödeme alınmaz.
