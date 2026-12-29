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
| 5 | Misafir sepeti, satıcı başına kargo, favori, adres, kupon | ✅ | 81 il ve 973 ilçe listeden seçilir |
| 6 | 1 sipariş + satıcı başına alt sipariş, stok kilidi, çift gönderim koruması | ✅ | |
| 6 | iyzico sandbox ve 3D Secure | 🟡 | Kod ve testler hazır (taklit sunucuyla). `.env` içine sandbox anahtarları girilip gerçek sandbox'ta denenmeli; o zamana kadar demo ödeme çalışır |
| 7 | Durum geçişleri, kargo, bildirim, 14 gün iade, onaylı yorum | ✅ | |
| 8 | Yönetim paneli, komisyon, raporlar, CSV, hakediş | ✅ | |
| 8 | Filament | 🟡 | PDF'teki alternatif kullanıldı: kendi Blade panelimiz |
| 9 | REST API, sayfalama, hız sınırı, önbellek, 15'ten az sorgu | ✅ | |
| 9 | Laravel Sanctum | ✅ | Token'lar 30 gün geçerli |
| 9 | Yazım hatasına toleranslı arama | 🟡 | Kendi düzelticimiz (Levenshtein). Laravel Scout + Meilisearch kullanılmadı, ayrı sunucu ister |
| 10 | 40+ test, Pint, GitHub Actions | ✅ | |
| 10 | Canlı yayın, HTTPS | ✅ | Railway + MySQL |
| 10 | Proje raporu, sunum | ❌ | |

## Final demosu

- [ ] Yeni müşteri olarak kayıt ol
- [ ] İki farklı mağazadan ürün al (ör. Beyaz Keten Gömlek ve Mavi Beyaz Gömlek)
- [ ] `satici1@example.com` ile siparişi hazırla ve kargola
- [ ] Müşteri olarak takip numarasını gör
- [ ] `admin@example.com` ile ciroyu göster
