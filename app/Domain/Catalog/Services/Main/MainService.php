<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Main;

use App\Domain\Catalog\Repositories\MainRepository;
use App\Domain\Catalog\Services\Price\PriceCalculatorService;
use Illuminate\Support\Collection;

final class MainService
{
    public function __construct(
        private readonly MainRepository $repository,
        private readonly PriceCalculatorService $calculator,
    ) {}

    /**
     * @return array{popular: Collection, sale: Collection}
     */
    public function getAll(int $limit): array
    {
        $popular = $this->repository->getPopular($limit);
        $sale    = $this->repository->getSale($limit);

        return [
            'popular' => $this->applyFinalPrices($popular),
            'sale'    => $this->applyFinalPrices($sale),
        ];
    }

    public function getPopular(int $limit): Collection
    {
        return $this->applyFinalPrices(
            $this->repository->getPopular($limit)
        );
    }

    public function getSale(int $limit): Collection
    {
        return $this->applyFinalPrices(
            $this->repository->getSale($limit)
        );
    }

    private function applyFinalPrices(Collection $products): Collection
    {
        return $products->each(function ($product): void {
            if (!$product->relationLoaded('prices')) {
                return;
            }

            $salePercent = (int) ($product->sale_percent ?? 0);

            $product->prices->transform(function ($priceItem) use ($salePercent) {
                if ($priceItem->price === null || (float) $priceItem->price <= 0) {
                    $priceItem->final_price = null;
                    return $priceItem;
                }

                $priceItem->final_price = $this->calculator->calculate(
                    (float) $priceItem->price,
                    $salePercent
                );

                return $priceItem;
            });
        });
    }
}
