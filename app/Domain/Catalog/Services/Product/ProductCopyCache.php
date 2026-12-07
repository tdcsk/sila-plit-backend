<?php

namespace App\Domain\Catalog\Services\Product;

use Illuminate\Support\Facades\Cache;

class ProductCopyCache
{
    private const CACHE_PREFIX = 'product_copy_';

    public static function set(int $subcategoryId, int $productId): void
    {
        Cache::put(self::CACHE_PREFIX . $subcategoryId, $productId, now()->addHours(1));
    }

    public static function get(int $subcategoryId): ?int
    {
        return Cache::get(self::CACHE_PREFIX . $subcategoryId);
    }

    public static function forget(int $subcategoryId): void
    {
        Cache::forget(self::CACHE_PREFIX . $subcategoryId);
    }
}
