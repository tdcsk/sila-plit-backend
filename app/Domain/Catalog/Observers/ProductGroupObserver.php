<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Observers;

use App\Domain\Catalog\Models\ProductGroup;
use App\Domain\Catalog\Services\Product\ProductCacheService;

final class ProductGroupObserver
{
    public function saved(ProductGroup $group): void
    {
        app(ProductCacheService::class)->bumpVersion();
    }

    public function deleted(ProductGroup $group): void
    {
        app(ProductCacheService::class)->bumpVersion();
    }
}
