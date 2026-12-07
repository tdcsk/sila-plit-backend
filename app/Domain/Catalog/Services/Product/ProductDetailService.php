<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Product;

use App\Domain\Catalog\Http\Resources\Product\ProductDetailResource;
use App\Domain\Catalog\Http\Resources\Subcategory\SubcategoryHelperResource;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Repositories\ProductRepository;
use App\Domain\Catalog\Services\Price\PriceCalculatorService;

final class ProductDetailService
{
    public function __construct(
        private readonly ProductRepository $repository,
        private readonly PriceCalculatorService $calculator,
        private readonly ProductCacheService $cache,
    ) {}

    /**
     * @return array<string,mixed>
     */
    public function getBySlug(
        string $slug,
        ?string $groupSlug = null
    ): array {
        $regionId = app('currentRegion')?->id ?? 0;

        return $this->cache->rememberDetail(
            regionId: $regionId,
            slug: $slug,
            groupSlug: $groupSlug,
            callback: function () use ($slug, $groupSlug) {

                $product = $this->repository
                    ->findBySlugForFrontend(
                        slug: $slug,
                        groupSlug: $groupSlug
                    );

                $this->applyFinalPrices($product);

                if ($product->relationLoaded('relatedProducts')) {
                    foreach ($product->relatedProducts as $related) {
                        $this->applyFinalPrices($related);
                    }
                }

                $subcategory = $product->subcategories->first();

                return [
                    'helper' => $subcategory
                        ? new SubcategoryHelperResource($subcategory)
                        : null,

                    'product' => new ProductDetailResource($product),
                ];
            }
        );
    }

    private function applyFinalPrices(Product $product): void
    {
        if (!$product->relationLoaded('prices')) {
            return;
        }

        $salePercent = (int) ($product->sale_percent ?? 0);

        $product->prices->transform(function ($priceItem) use ($salePercent) {
            $priceItem->final_price = $this->calculator->calculate(
                (float) $priceItem->price,
                $salePercent,
            );

            return $priceItem;
        });
    }
}
