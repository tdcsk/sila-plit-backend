<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Observers;

use App\Domain\Catalog\Models\Subcategory;
use App\Domain\Catalog\Services\Product\ProductCacheService;

final class SubcategoryObserver
{
    public function saved(Subcategory $subcategory): void
    {
        app(ProductCacheService::class)->bumpVersion();
    }

    public function deleted(Subcategory $subcategory): void
    {
        app(ProductCacheService::class)->bumpVersion();
    }
}
