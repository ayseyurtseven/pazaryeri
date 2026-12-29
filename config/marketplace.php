<?php

return [

    // Kargo ücreti satıcı başına hesaplanır (TL).
    'shipping_fee' => env('MARKETPLACE_SHIPPING_FEE', '49.90'),
    'free_shipping_threshold' => env('MARKETPLACE_FREE_SHIPPING', '300.00'),

    // Teslimattan sonra iade talebi açılabilecek gün sayısı.
    'return_window_days' => 14,

    'max_quantity_per_item' => 20,

    // Örnek hesapların şifresi. README herkese açık olduğu için canlıda DEMO_PASSWORD ile değiştirilmeli.
    'demo_password' => env('DEMO_PASSWORD', 'Password123!'),

    // "demo" (tahsilat yapmaz) ya da "iyzico" (anahtarlar .env içinde).
    'payment_gateway' => env('PAYMENT_GATEWAY', 'demo'),
    'payment_timeout_minutes' => 35,

    'cities' => [
        'Adana', 'Adıyaman', 'Afyonkarahisar', 'Ağrı', 'Aksaray', 'Amasya', 'Ankara', 'Antalya', 'Ardahan', 'Artvin',
        'Aydın', 'Balıkesir', 'Bartın', 'Batman', 'Bayburt', 'Bilecik', 'Bingöl', 'Bitlis', 'Bolu', 'Burdur',
        'Bursa', 'Çanakkale', 'Çankırı', 'Çorum', 'Denizli', 'Diyarbakır', 'Düzce', 'Edirne', 'Elazığ', 'Erzincan',
        'Erzurum', 'Eskişehir', 'Gaziantep', 'Giresun', 'Gümüşhane', 'Hakkari', 'Hatay', 'Iğdır', 'Isparta', 'İstanbul',
        'İzmir', 'Kahramanmaraş', 'Karabük', 'Karaman', 'Kars', 'Kastamonu', 'Kayseri', 'Kilis', 'Kırıkkale', 'Kırklareli',
        'Kırşehir', 'Kocaeli', 'Konya', 'Kütahya', 'Malatya', 'Manisa', 'Mardin', 'Mersin', 'Muğla', 'Muş',
        'Nevşehir', 'Niğde', 'Ordu', 'Osmaniye', 'Rize', 'Sakarya', 'Samsun', 'Siirt', 'Sinop', 'Sivas',
        'Şanlıurfa', 'Şırnak', 'Tekirdağ', 'Tokat', 'Trabzon', 'Tunceli', 'Uşak', 'Van', 'Yalova', 'Yozgat', 'Zonguldak',
    ],

];
