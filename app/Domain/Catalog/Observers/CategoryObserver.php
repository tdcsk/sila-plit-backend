<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Observers;

use App\Domain\Catalog\Models\Category;
use App\Domain\Catalog\Services\Product\ProductCacheService;

final class CategoryObserver
{
    public function saved(Category $category): void
    {
        app(ProductCacheService::class)->bumpVersion();
    }

    public function deleted(Category $category): void
    {
        app(ProductCacheService::class)->bumpVersion();
    }
}
