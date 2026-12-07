<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Filter;

use App\Domain\Catalog\Http\Resources\Unit\UnitResource;
use App\Domain\Catalog\Repositories\BrandRepository;
use App\Domain\Catalog\Repositories\CatalogRangeRepository;
use App\Domain\Catalog\Repositories\MaterialRepository;
use Illuminate\Database\Eloquent\Collection;

final class FilterService
{
    public function __construct(
        private readonly BrandRepository $brandRepository,
        private readonly MaterialRepository $materialRepository,
        private readonly CatalogRangeRepository $rangeRepository,
    ) {}

    public function getAll(?string $slug = null, ?string $model = null): array
    {
        return [
            'brands' => $this->getBrands($slug, $model),
            'materials' => $this->getMaterials($slug, $model),
            'dimensions' => $this->getDimensions($slug, $model),
            'price' => $this->getPrice($slug, $model),
        ];
    }

    public function getBrands(?string $slug = null, ?string $model = null): Collection
    {
        if (!$slug || !$model) {
            return $this->brandRepository->getAllActive();
        }

        return $this->brandRepository->getByContext($slug, $model);
    }

    public function getMaterials(?string $slug = null, ?string $model = null): Collection
    {
        if (!$slug || !$model) {
            return $this->materialRepository->getAllActive();
        }

        return $this->materialRepository->getByContext($slug, $model);
    }

    /**
     * @return array{
     *   length: ?array{min:float, max:float, unit:UnitResource},
     *   width:  ?array{min:float, max:float, unit:UnitResource},
     *   depth:  ?array{min:float, max:float, unit:UnitResource}
     * }
     */
    public function getDimensions(?string $slug = null, ?string $model = null): array
    {
        return [
            'length' => $this->buildDimensionRange('length', $slug, $model),
            'width'  => $this->buildDimensionRange('width',  $slug, $model),
            'depth'  => $this->buildDimensionRange('depth',  $slug, $model),
        ];
    }

    /**
     * @return array{min:float, max:float}|null
     */
    public function getPrice(?string $slug = null, ?string $model = null): ?array
    {
        return $this->rangeRepository->priceRange($slug, $model);
    }

    private function buildDimensionRange(
        string $axis,
        ?string $slug,
        ?string $model,
    ): ?array {
        $range = $this->rangeRepository->dimensionRange($axis, $slug, $model);

        if (!$range) {
            return null;
        }

        return [
            'min' => $range['min'],
            'max' => $range['max'],
            'unit' => new UnitResource($range['unit']),
        ];
    }
}
