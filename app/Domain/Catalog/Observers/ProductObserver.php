<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Observers;

use App\Domain\Catalog\Jobs\RebuildPriceTemplateJob;
use App\Domain\Catalog\Services\Product\ProductCacheService;
use App\Domain\Catalog\Models\Product;

final class ProductObserver
{
    public function saved(Product $product): void
    {
        RebuildPriceTemplateJob::dispatch();
        app(ProductCacheService::class)->bumpVersion();
    }

    public function deleted(Product $product): void
    {
        RebuildPriceTemplateJob::dispatch();
        app(ProductCacheService::class)->bumpVersion();
    }
}
