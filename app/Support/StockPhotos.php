<?php

namespace App\Support;

use App\Models\Product;

/** Görseli yüklenmemiş ürünler için kategoriye uygun örnek fotoğraf adresi. */
final class StockPhotos
{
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
        $category = mb_strtolower($product->category->name ?? '', 'UTF-8');
        $pool = self::DEFAULT;

        foreach (self::PHOTOS as $keyword => $photos) {
            if (str_contains($category, $keyword)) {
                $pool = $photos;
                break;
            }
        }

        return 'https://images.unsplash.com/photo-'.$pool[crc32($product->name) % count($pool)]."?auto=format&fit=crop&w={$width}&q=80";
    }
}
