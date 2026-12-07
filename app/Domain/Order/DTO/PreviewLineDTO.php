<?php

declare(strict_types=1);

namespace App\Domain\Order\DTO;

use App\Domain\Catalog\Models\PriceListItem;
use App\Domain\Catalog\Models\Product;
use App\Domain\Order\Enums\PreviewLineReason;

final readonly class PreviewLineDTO
{
    public function __construct(
        public int $productId,
        public int $unitId,
        public ?Product $product,
        public int $quantity,
        public ?string $unitPrice,
        public ?string $subtotal,
        public bool $isOnRequest,
        public ?PriceListItem $priceListItem = null,
        public ?PreviewLineReason $reason = null,
    ) {}

    public function isActive(): bool
    {
        return $this->reason === null;
    }
}
