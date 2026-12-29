# Kabul kriterleri

Durum: ✅ yapıldı ve test edildi · 🟡 alternatifle yapıldı, hoca onayı gerekir · ❌ eksik

| Hafta | Konu | Durum | Not |
|---|---|---|---|
| 1 | Migration, seeder (1 admin, 5 satıcı, 20 müşteri, 15 kategori, 100 ürün) | ✅ | `migrate:fresh --seed` SQLite ve MySQL 8'de çalışır |
| 1 | `main` dalı, etiketler, Kanban panosu | ❌ | GitHub'da ekip tarafından yapılmalı |
| 2 | Kayıt, giriş, roller, 403, kategori yönetimi, Türkçe hatalar | ✅ | |
| 2 | spatie/laravel-permission | 🟡 | PDF'teki alternatif kullanıldı: rol + middleware + Policy |
| 3 | Vitrin, varyant seçimi (Livewire), çoklu görsel, küçük resim | ✅ | |
| 4 | Arama, öneri, URL'de saklanan filtreler, satıcı başvurusu, ürün yönetimi | ✅ | MySQL'de FULLTEXT kullanılır |
| 5 | Misafir sepeti, satıcı başına kargo, favori, adres, kupon | ✅ | İl listeden seçilir, ilçe elle yazılır |
| 6 | 1 sipariş + satıcı başına alt sipariş, stok kilidi, çift gönderim koruması | ✅ | |
| 6 | iyzico sandbox ve 3D Secure | ❌ | Demo ödeme var. iyzico test anahtarları gerekir |
| 7 | Durum geçişleri, kargo, bildirim, 14 gün iade, onaylı yorum | ✅ | |
| 8 | Yönetim paneli, komisyon, raporlar, CSV, hakediş | ✅ | |
| 8 | Filament | 🟡 | PDF'teki alternatif kullanıldı: kendi Blade panelimiz |
| 9 | REST API, sayfalama, hız sınırı, önbellek, 15'ten az sorgu | ✅ | |
| 9 | Laravel Sanctum | ❌ | Kendi token yapımız kullanılıyor, Sanctum'a geçilmeli |
| 9 | Scout / Meilisearch, yazım hatasına toleranslı arama | ❌ | |
| 10 | 40+ test, Pint, GitHub Actions | ✅ | |
| 10 | Canlı yayın, HTTPS, proje raporu, sunum | ❌ | Ekip tarafından yapılmalı |

## Final demosu

- [ ] Yeni müşteri olarak kayıt ol
- [ ] İki farklı mağazadan ürün al (ör. Beyaz Keten Gömlek ve Mavi Beyaz Gömlek)
- [ ] `satici1@example.com` ile siparişi hazırla ve kargola
- [ ] Müşteri olarak takip numarasını gör
- [ ] `admin@example.com` ile ciroyu göster
