<?php

namespace App\Actions\Products;

use App\Enums\ApprovalStatus;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaveProductAction
{
    /**
     * @param  array<string, mixed>  $data  Form Request'ten gelen doğrulanmış veri
     * @param  list<UploadedFile>  $images
     */
    public function execute(Seller $seller, array $data, array $images = [], ?Product $product = null): Product
    {
        $product = DB::transaction(function () use ($seller, $data, $product) {
            $product ??= new Product([
                'seller_id' => $seller->id,
                'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(6)),
            ]);

            $product->fill(Arr::only($data, ['name', 'description', 'category_id', 'brand_id']));

            // Yeni ürün ya da içeriği değişen ürün yönetici onayına gider; yalnızca fiyat/stok değişirse gitmez.
            if (! $product->exists || $product->isDirty()) {
                $product->status = ApprovalStatus::Pending;
            }
            $product->save();

            $kept = [];
            foreach ($data['variants'] as $row) {
                $values = Arr::only($row, ['color', 'size', 'price', 'discount_price', 'stock']);
                $variant = isset($row['id']) ? $product->variants()->whereKey($row['id'])->first() : null;

                if ($variant) {
                    $variant->update($values);
                } else {
                    $variant = $product->variants()->create([...$values, 'sku' => 'SKU-'.Str::upper(Str::random(12))]);
                }
                $kept[] = $variant->id;
            }
            $product->variants()->whereKeyNot($kept)->get()->each->delete();

            foreach ($data['remove_media'] ?? [] as $mediaId) {
                $product->media()->whereKey($mediaId)->first()?->delete();
            }

            return $product;
        });

        foreach ($images as $image) {
            $product->addMedia($image)->usingFileName(Str::random(20).'.'.$image->extension())->toMediaCollection('images');
        }

        if ($images !== [] && $product->status !== ApprovalStatus::Pending) {
            $product->update(['status' => ApprovalStatus::Pending]);
        }

        return $product;
    }
}
