<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'image',
        'url',
        'sort',
        'is_active',
    ];

    public function imageUrl(): string
    {
        return self::resolveUrl($this->image);
    }

    public static function resolveUrl(string $image): string
    {
        return str_starts_with($image, 'http') ? $image : asset('storage/'.$image);
    }

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
