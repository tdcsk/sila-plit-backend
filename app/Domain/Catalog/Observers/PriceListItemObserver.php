<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Observers;

use App\Domain\Catalog\Models\PriceListItem;
use App\Domain\Catalog\Services\Product\ProductCacheService;

final class PriceListItemObserver
{
    public function saved(PriceListItem $item): void
    {
        app(ProductCacheService::class)->bumpVersion();
    }

    public function deleted(PriceListItem $item): void
    {
        app(ProductCacheService::class)->bumpVersion();
    }
}
