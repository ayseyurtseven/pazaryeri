<?php

namespace App\Support;

use App\Models\Product;

/** Görseli yüklenmemiş ürünler için kategoriye uygun örnek fotoğraf adresi. */
final class StockPhotos
{
    /** Örnek ürünlerin her biri için ayrı fotoğraf (Unsplash lisansı: ücretsiz kullanım). */
    public const array PRODUCTS = [
        'Beyaz Keten Gömlek' => '1713881587420-113c1c43e28a',
        'Mavi Beyaz Gömlek' => '1617117475026-2eb3e68b63cf',
        'Beyaz Polo Tişört' => '1625698311031-f0dd15be5144',
        'Kahverengi Bomber Ceket' => '1591047139829-d91aecb6caea',
        'Siyah Deri Ceket' => '1551028719-00167b16eac5',
        'Mavi Kot Ceket' => '1611312449408-fcece27cdbb7',
        'Mavi Fermuarlı Kapüşonlu' => '1624548140129-74786c5f1279',
        'Püsküllü Örgü Panço' => '1434389677669-e08b4cac3105',
        'Kırmızı Kolsuz Elbise' => '1595777457583-95e059d581b8',
        'Siyah Askılı Elbise' => '1618932260643-eee4a2f652a6',
        'Kırmızı Spor Ayakkabı' => '1542291026-7eec264c27ff',
        'Yeşil Koşu Ayakkabısı' => '1606107557195-0e29a4b5b4aa',
        'Bordo Kanvas Ayakkabı' => '1525966222134-fcfa99b8ae77',
        'Pastel Sneaker' => '1595950653106-6c9ebd614d3a',
        'Kahverengi Sneaker' => '1549298916-b41d501d3772',
        'Siyah Deri Sneaker' => '1543508282-6319a3e2621f',
        'Turuncu Beyaz Spor Ayakkabı' => '1600185365926-3a2ce3cdb9eb',
        'Beyaz Delikli Sneaker' => '1608231387042-66d1773070a5',
        'Beyaz Kısa Bilekli Sneaker' => '1544441893-675973e31985',
        'Kahverengi Deri Bot' => '1479064555552-3ef4979f8908',
        'Kahverengi Deri El Çantası' => '1598532163257-ae3c6b2524b6',
        'Kırmızı Deri Çanta' => '1584917865442-de89df76afd3',
        'Siyah Deri El Çantası' => '1614179689702-355944cd0918',
        'Kahverengi Çapraz Çanta' => '1600857062241-98e5dba7f214',
        'Kapitone Bej Çanta' => '1758171692659-024183c2c272',
        'Taba Omuz Çantası' => '1590874103328-eac38a683ce7',
        'Beyaz El Çantası' => '1682745230951-8a5aa9a474a0',
        'Altın Tokalı Kahverengi Çanta' => '1774702535771-eec0c74d6cb9',
        'Siyah Deri Omuz Çantası' => '1705909237050-7a7625b47fac',
        'Gri Tokalı Deri Çanta' => '1605733513597-a8f8341084e6',
        'Burgulu Halka Küpe' => '1617038220319-276d3cfab638',
        'Kırmızı Taşlı Yüzük' => '1775651958524-e128964602cf',
        'Gümüş Kolye' => '1611652022419-a9419f74343d',
        'Ay Uçlu İkili Kolye' => '1599643478518-a784e5dc4c8f',
        'Mavi Taşlı Gümüş Küpe' => '1535632066927-ab7c9ab60908',
        'Dörtlü İnce Kolye Seti' => '1782400027969-a4970b076eb1',
        'Zarif Altın Rengi Kolye' => '1585960622850-ed33c41d6418',
        'Altın Rengi Zincir Bileklik' => '1602173574767-37ac01994b2a',
        'Üçlü Taşlı Yüzük Seti' => '1543294001-f7cd5d7fb516',
        'Çoklu Bileklik Seti' => '1761637928325-058cddf06ca5',
        'Klasik Kol Saati' => '1523170335258-f5ed11844a49',
        'Beyaz Kadranlı Gümüş Saat' => '1620625515032-6ed0c1790c75',
        'Şık Metal Kol Saati' => '1772638904164-eed7c6b1e57e',
        'Kahverengi Kayışlı Kronograf' => '1524805444758-089113d48a6d',
        'Deri Bantlı Kronograf Saat' => '1542496658-e33a6d0d50f6',
        'Siyah Gümüş Kronograf' => '1622434641406-a158123450f9',
        'Altın Kadranlı Dalgıç Saati' => '1767009951316-c3d2b63179ef',
        'Minimal Kol Saati' => '1524592094714-0f0654e20314',
        'Gümüş Kronograf Saat' => '1609587312208-cea54be969e7',
        'Spor Kronograf Saat' => '1773755060442-6d128b70dd20',
        'Gece Altını Parfüm' => '1594035910387-fea47794261f',
        'Turkuaz Esinti Parfüm' => '1587017539504-67cfbddac569',
        'Gümüş Kapaklı Parfüm' => '1761659760494-32b921a2449f',
        'Saf Cam Parfüm' => '1458538977777-0549b2370168',
        'Güneşli Bahçe Parfüm' => '1622618991746-fe6004db3a47',
        'Siyah Kapaklı Parfüm' => '1760920250029-36af9369a0bb',
        'Berrak Su Parfüm' => '1615634260167-c8cdede054de',
        'Amber Gecesi Parfüm' => '1585218334450-afcf929da36e',
        'Günlük Parfüm Spreyi' => '1784183972601-17a1b00ea05e',
        'Papatya Bahçesi Parfüm' => '1763986665850-6e66549aa8e0',
        'Kablosuz Kulaklık' => '1505740420928-5e560c06d30e',
        'Krem Kulak Üstü Kulaklık' => '1766338055584-5ffe426a7e57',
        'Siyah Kablosuz Kulaklık' => '1618366712010-f4ae9c647dcb',
        'Altın Rengi Kablosuz Kulaklık' => '1545127398-14699f92334b',
        'Günlük Kulak Üstü Kulaklık' => '1641048930621-ab5d225ae5b0',
        'Pembe Kablosuz Kulaklık' => '1613040809024-b4ef7ba99bc3',
        'Siyah Gümüş Stüdyo Kulaklığı' => '1583394838336-acd977736f90',
        'Klasik Kulak Üstü Kulaklık' => '1585298723682-7115561c51b7',
        'Kahverengi Kablolu Kulaklık' => '1484704849700-f032a568e944',
        'Beyaz Kulak Üstü Kulaklık' => '1625786682948-2168238883d2',
        'Beyaz Seramik Vazo' => '1572048572872-2394404cf1f3',
        'Cam Kavanozda Beyaz Mum' => '1757688525739-8d1e13daf44f',
        'Kahverengi Cam Kokulu Mum' => '1612293905607-b003de9e54fb',
        'Pirinç Şamdan' => '1537948756265-406a522f1a45',
        'Kahverengi Beyaz Masa Lambası' => '1517991104123-1d56a6e81ed9',
        'Ahşap Tabanlı Lamba' => '1769255119650-f658d3dbc397',
        'Beyaz Masa Lambası' => '1570974802254-4b0ad1a755f5',
        'Altın Rengi Masa Lambası' => '1542728928-1413d1894ed1',
        'Yuvarlak Duvar Saati' => '1563861826100-9cb868fdbe1c',
        'Pirinç Duvar Saati' => '1558603655-491ecfa8324f',
        'Kırmızı Tencere Seti' => '1584990347163-2b86b71390d6',
        'Üçlü Çelik Tencere Seti' => '1584990347193-6bebebfeaeee',
        'Kızartma Tavası' => '1518291344630-4857135fb581',
        'Beyaz Seramik Kupa' => '1616241673111-508b4662c707',
        'Altın Kulplu Üçlü Kupa Seti' => '1781150363941-0733ec2cbf58',
        'Altılı Renkli Fincan Seti' => '1781150363981-68490a49abeb',
        'İkili Beyaz Kupa Seti' => '1542556398-95fb5b9f9b48',
        'Doğal Seramik Kupa Çifti' => '1766848482243-4379ac576b1d',
        'Mavi Saklama Kutusu' => '1556910633-5099dc3971e8',
        'Ahşap Kase ve Tabak Seti' => '1779110416136-022feebe4192',
        'Beyaz Spiralli Defter' => '1612367980327-7454a7276aa7',
        'Beyaz Not Defteri' => '1620275765334-4ed948bb4502',
        'Çizgili Defter' => '1591195852468-03a01d1375d6',
        'Kareli Defter Seti' => '1787640619073-3dcb10c316c4',
        'Boş Sayfalı Defter' => '1760720962384-e470ee773c1f',
        'Karton Kapaklı Kitap Seti' => '1610116306796-6fea9f4fae38',
        'Roman Seti' => '1543002588-bfa74002ed7e',
        'Klasik Ciltli Kitaplar' => '1513185041617-8ab03f83d6c5',
        'Kahve Molası Kitabı' => '1544716278-ca5e3f4abd8c',
        'Deneme Kitabı' => '1766250423719-4041f462bbb5',
    ];

    /** Görselsiz diğer ürünler için kategoriye göre yedek fotoğraflar. */
    private const array PHOTOS = [
        'giyim' => ['1529139574466-a303027c1d8b', '1483985988355-763728e1935b', '1490481651871-ab68de25d43d'],
        'ayakkabı' => ['1542291026-7eec264c27ff', '1543163521-1bf539c55dd2', '1460353581641-37baddab0fa2'],
        'çanta' => ['1584917865442-de89df76afd3', '1553062407-98eeb64c6a62', '1590874103328-eac38a683ce7'],
        'takı' => ['1515562141207-7a88fb7ce338', '1611652022419-a9419f74343d', '1617038220319-276d3cfab638'],
        'saat' => ['1523275335684-37898b6baf30', '1524592094714-0f0654e20314', '1434056886845-dac89ffe9b56'],
        'aksesuar' => ['1508296695146-257a814070b4', '1511499767150-a48a237f0083'],
        'kozmetik' => ['1596462502278-27bfdc403348', '1608248543803-ba4f8c70ae0b', '1522335789203-aabd1fc54bc9'],
        'parfüm' => ['1541643600914-78b084683601', '1594035910387-fea47794261f'],
        'elektronik' => ['1505740420928-5e560c06d30e', '1593359677879-a4bb92f829d1'],
        'kulaklık' => ['1505740420928-5e560c06d30e'],
        'dekorasyon' => ['1616486338812-3dadae4b4ace', '1600210492486-724fe5c67fb0'],
        'mutfak' => ['1556911220-bff31c812dba', '1556912172-45b7abe8b7e1'],
        'kitap' => ['1544947950-fa07a98d237f', '1512820790803-83ca734da794'],
        'spor' => ['1461896836934-ffe607ba8211', '1517836357463-d25dfeac3438'],
        'oyuncak' => ['1596461404969-9ae70f2830c1', '1558060370-d644479cb6f7'],
    ];

    private const array DEFAULT = ['1490312278390-ab64016e0aa9', '1513364776144-60967b0f800f'];

    public static function for(Product $product, int $width): string
    {
        return self::url(self::PRODUCTS[$product->name] ?? self::fallback($product), $width);
    }

    public static function url(string $photo, int $width): string
    {
        return "https://images.unsplash.com/photo-{$photo}?auto=format&fit=crop&w={$width}&h={$width}&q=80";
    }

    private static function fallback(Product $product): string
    {
        $category = mb_strtolower($product->category->name ?? '', 'UTF-8');
        $pool = self::DEFAULT;

        foreach (self::PHOTOS as $keyword => $photos) {
            if (str_contains($category, $keyword)) {
                $pool = $photos;
                break;
            }
        }

        return $pool[crc32($product->name) % count($pool)];
    }
}
