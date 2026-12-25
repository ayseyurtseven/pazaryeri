# Pazaryeri E-Ticaret Projesi

## Proje Hakkında

Bu proje, birden fazla satıcının ürünlerini sergileyebildiği ve müşterilerin bu ürünleri satın alabildiği Laravel tabanlı bir e-ticaret pazaryeri sistemidir.

Sistem; yönetici, satıcı ve müşteri rollerinden oluşmaktadır.

## Kullanılan Teknolojiler

- PHP
- Laravel 13
- MySQL
- React
- JavaScript
- HTML
- CSS
- Composer
- NPM

## Temel Özellikler

- Kullanıcı kayıt ve giriş işlemleri
- Yönetici, satıcı ve müşteri rolleri
- Satıcı mağazası yönetimi
- Kategori ve marka yönetimi
- Ürün ve ürün varyantı yönetimi
- Sepet ve favoriler
- Sipariş ve ödeme yönetimi
- İade talepleri
- Ürün değerlendirme ve yorumları
- Satıcı ödeme takibi
- Banner yönetimi

## Veritabanı

Proje MySQL veritabanı kullanmaktadır.

Veritabanında kullanıcılar, adresler, satıcılar, kategoriler, markalar, ürünler, ürün varyantları, sepetler, siparişler, ödemeler ve diğer pazaryeri tabloları bulunmaktadır.

## Kurulum

Projeyi bilgisayarınıza indirdikten sonra terminalde aşağıdaki komutları çalıştırın:

```bash
composer install
npm install
```

`.env.example` dosyasını `.env` olarak kopyalayın ve veritabanı bilgilerinizi düzenleyin.

Ardından:

```bash
php artisan key:generate
php artisan migrate
php artisan db:seed --class=MarketplaceSeeder
npm run build
php artisan serve
```

Uygulamaya tarayıcı üzerinden erişmek için:

`http://127.0.0.1:8000`

## Örnek Veriler

MarketplaceSeeder ile örnek veriler oluşturulmaktadır:

- 1 yönetici
- 5 satıcı
- 20 müşteri
- 15 kategori
- 100 ürün

## Geliştirme

Proje, yazılım geliştirme dersi kapsamında ekip çalışmasıyla geliştirilmektedir.
