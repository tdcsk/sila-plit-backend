<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Product;

use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Services\Product\ProductCacheService;
use Illuminate\Support\Facades\DB;

final class ToggleProductAction
{
    public function __construct(
        private readonly ProductCacheService $cache,
    ) {}

    public function run(Product $product): Product
    {
        return DB::transaction(function () use ($product): Product {
            $product->update([
                'is_active' => !$product->is_active,
            ]);

            $this->cache->bumpVersion();

            return $product->refresh();
        });
    }
}
