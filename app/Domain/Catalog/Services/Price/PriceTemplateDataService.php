<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Price;

use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\Unit;

final class PriceTemplateDataService
{
    public function getHeader(): array
    {
        $units = Unit::active()
            ->sorted()
            ->pluck('title')
            ->toArray();

        return array_merge(['h1', 'sku'], $units);
    }

    public function getRows(): iterable
    {
        $unitsCount = Unit::active()->count();

        return Product::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->cursor()
            ->map(function ($product) use ($unitsCount) {
                return array_merge(
                    [$product->h1, $product->sku],
                    array_fill(0, $unitsCount, '')
                );
            });
    }
}
