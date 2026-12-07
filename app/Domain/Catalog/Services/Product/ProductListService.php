<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Product;

use App\Domain\Catalog\DTO\ProductFilterDTO;
use App\Domain\Catalog\Http\Resources\Product\ProductShortResource;
use App\Domain\Catalog\Http\Resources\ProductGroup\ProductGroupHelperResource;
use App\Domain\Catalog\Http\Resources\Subcategory\SubcategoryHelperResource;
use App\Domain\Catalog\Repositories\ProductRepository;
use App\Domain\Catalog\Services\Price\PriceCalculatorService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

final class ProductListService
{
    public function __construct(
        private readonly ProductRepository $repository,
        private readonly PriceCalculatorService $calculator,
        private readonly ProductCacheService $cache,
    ) {}

    public function bySubcategoryForFrontend(
        string $slug,
        ProductFilterDTO $filter
    ): array {
        $paginator = $this->repository
            ->bySubcategorySlug($slug, $filter);

        $subcategory = $this->repository
            ->findSubcategoryBySlugForFrontend($slug);

        return $this->formatResponse(
            paginator: $paginator,
            type: 'subcategory',
            slug: $slug,
            filter: $filter,
            helper: $subcategory
                ? new SubcategoryHelperResource($subcategory)
                : null,
        );
    }

    public function byGroupForFrontend(
        string $slug,
        ProductFilterDTO $filter
    ): array {
        $paginator = $this->repository
            ->byGroupSlug($slug, $filter);

        $group = $this->repository
            ->findProductGroupBySlugForFrontend($slug);

        return $this->formatResponse(
            paginator: $paginator,
            type: 'group',
            slug: $slug,
            filter: $filter,
            helper: $group
                ? new ProductGroupHelperResource($group)
                : null,
        );
    }

    private function formatResponse(
        LengthAwarePaginator $paginator,
        string $type,
        string $slug,
        ProductFilterDTO $filter,
        ?JsonResource $helper = null,
    ): array {
        $regionId = app('currentRegion')?->id ?? 0;
        $page = $paginator->currentPage();
        $filtersHash = md5(json_encode($filter));

        return $this->cache->rememberList(
            regionId: $regionId,
            type: $type,
            slug: $slug,
            page: $page,
            filtersHash: $filtersHash,
            callback: function () use ($paginator, $helper) {

                $items = collect($paginator->items())
                    ->map(function ($product) {

                        if ($product->relationLoaded('prices')) {
                            $product->prices->transform(function ($priceItem) use ($product) {
                                $priceItem->final_price = $this->calculator->calculate(
                                    (float) $priceItem->price,
                                    (int) $product->sale_percent
                                );

                                return $priceItem;
                            });
                        }

                        return $product;
                    });

                return [
                    'helper' => $helper,
                    'items' => ProductShortResource::collection($items),
                    'pagination' => [
                        'page' => $paginator->currentPage(),
                        'per_page' => $paginator->perPage(),
                        'total' => $paginator->total(),
                    ],
                ];
            }
        );
    }
}
