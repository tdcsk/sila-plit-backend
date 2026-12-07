<?php

declare(strict_types=1);

namespace App\Domain\Catalog\DTO;

final class ProductFilterDTO
{
    public function __construct(
        public readonly ?float $priceMin,
        public readonly ?float $priceMax,
        public readonly array $brandSlugs,
        public readonly array $materialSlugs,
        public readonly ?string $sort,
        public readonly int $page,
        public readonly int $perPage,
        public readonly bool $inStockFirst = true,
        public readonly ?DimensionFilterDTO $length = null,
        public readonly ?DimensionFilterDTO $width = null,
        public readonly ?DimensionFilterDTO $depth = null,
    ) {}
}
