<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Product;

use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Repositories\ProductSearchRepository;
use App\Domain\Catalog\Services\Price\PriceCalculatorService;
use Illuminate\Support\Collection;

final class ProductSearchService
{
    public function __construct(
        private readonly ProductSearchRepository $repository,
        private readonly PriceCalculatorService $calculator,
    ) {}

    public function search(string $query, int $limit = 5): Collection
    {
        $products = $this->repository->search($query, $limit);

        $products->each(function (Product $product) {
            if (!$product->relationLoaded('prices')) {
                return;
            }

            $product->prices->transform(function ($priceItem) use ($product) {
                if (
                    !$priceItem->is_on_request &&
                    ($priceItem->price === null || (float)$priceItem->price <= 0)
                ) {
                    return null;
                }

                $priceItem->final_price = $this->calculator->calculate(
                    (float) $priceItem->price,
                    (int) $product->sale_percent
                );

                return $priceItem;
            });

            $product->setRelation(
                'prices',
                $product->prices->filter()->values()
            );
        });

        return $products;
    }
}
