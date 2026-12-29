# ARMA: Çok Satıcılı E-Ticaret Pazaryeri

Laravel 13, Livewire 4, Tailwind CSS ve MySQL 8 ile yazılmış eğitim amaçlı pazaryeri. Ödeme demo'dur, gerçek para çekilmez.

## Gereksinimler

- **PHP 8.4+** (composer.lock'taki paketler 8.4 ister) ve `gd`, `exif`, `pdo_mysql` eklentileri
- Composer, Node.js 22, MySQL 8 (hızlı deneme için SQLite da olur)

## Kurulum

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

MySQL kullanmak için boş bir veritabanı açın ve `.env` içinde şunları düzenleyin:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pazaryeri
DB_USERNAME=root
DB_PASSWORD=
```

Sonra:

```bash
php artisan migrate:fresh --seed   # DİKKAT: veritabanındaki her şeyi siler, örnek veriyi kurar
php artisan storage:link           # yüklenen görseller için
npm run build
php artisan serve                  # http://localhost:8000
php artisan queue:work             # ayrı terminalde: e-posta ve küçük resimler
```

E-postalar varsayılan olarak `storage/logs/laravel.log` dosyasına yazılır. Mailpit için `.env` içinde `MAIL_MAILER=smtp`, `MAIL_PORT=1025` yapın.

## Demo hesapları

Hepsinin şifresi `Password123!`

| Rol | E-posta | Panel |
|---|---|---|
| Yönetici | `admin@example.com` | `/admin` |
| Satıcı | `satici1@example.com` (1-5) | `/satici` |
| Müşteri | `musteri1@example.com` (1-20) | `/hesabim` |

Kuponlar: `HOSGELDIN10` (%10, en az 200 TL), `ARMA50` (50 TL, en az 500 TL), `ESKI20` (süresi dolmuş, hata denemek için).

Bu şifreler herkese açıktır. Canlıya almadan önce değiştirin.

## iyzico sandbox

1. https://sandbox-merchant.iyzipay.com adresinde ücretsiz test hesabı açın, API ve gizli anahtarı alın.
2. `.env` içine yazın:

```
PAYMENT_GATEWAY=iyzico
IYZICO_API_KEY=sandbox-...
IYZICO_SECRET_KEY=sandbox-...
```

Müşteri iyzico'nun sayfasına yönlenir, 3D Secure zorunludur, kart bilgisi bu uygulamaya gelmez. Sonuç tarayıcıdan değil iyzico'nun sunucusundan sorulur; tutar ve sipariş numarası eşleşmezse para iade edilir. Yarım bırakılan ödemeler 35 dakika sonra kapanır (`php artisan odeme:suresi-dolan`).

## Canlıya alma (Railway)

Repo Railway'e bağlanınca `railway.json` kurulumu yapar; her yayında migration ve örnek veri çalışır (tekrar çalışması güvenlidir). Gerekli değişkenler: `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `DEMO_PASSWORD`, `RAILPACK_PHP_EXTENSIONS=gd,exif,pdo_mysql,intl`, `DB_CONNECTION=mysql` ve `DB_URL` (MySQL servisinin `MYSQL_URL` değeri).

Diskteki dosyalar kalıcı değildir: canlıda yüklenen görseller bir sonraki yayında silinir.

## Kod düzeni

| Klasör | İçerik |
|---|---|
| `app/Actions` | İş kuralları: sipariş oluşturma, durum değiştirme, iade, satıcı onayı |
| `app/Services` | Sepet, sepet hesabı, komisyon, katalog sorgusu, önbellek, raporlar |
| `app/Http/Requests` | Form doğrulama |
| `app/Policies` | Yetki kuralları |
| `app/Enums` | Roller ve durumlar; izin verilen sipariş durum geçişleri |
| `app/Payments` | Ödeme arayüzü, demo sağlayıcı ve iyzico |
| `app/Livewire` | Varyant seçimi ve arama önerisi |

### Önemli kurallar

- Para hesapları kuruş (tam sayı) ile yapılır, veritabanında `decimal(10,2)` saklanır.
- Sipariş tek transaction'dadır: kilit, stok, kupon, alt siparişler ve ödeme. Ödeme başarısızsa hepsi geri alınır.
- Aynı form iki kez gönderilirse `checkout_token` sayesinde tek sipariş oluşur.
- Kargo satıcı başına 49,90 TL, 300 TL ve üzeri ücretsizdir (`config/marketplace.php`).
- Komisyonda önce satıcıya özel oran, yoksa kategori oranı kullanılır. Kupon indirimini platform karşılar.

## Test ve kalite

```bash
npm run build                  # testler sayfaları açtığı için önce derleyin
php artisan test
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=1G
```

## Belgeler

- [Kabul kriterleri ve eksikler](docs/acceptance-checklist.md)
- [REST API](docs/api.md) ve [Postman koleksiyonu](docs/arma.postman_collection.json)
- [ER diyagramı](docs/er-diagram.md), [Wireframe](docs/wireframe.md)
