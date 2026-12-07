<?php

declare(strict_types=1);

namespace App\Domain\Order\DTO;

final class OrderPreviewDTO
{
    /**
     * @param PreviewLineDTO[] $active
     * @param PreviewLineDTO[] $inactive
     */
    public function __construct(
        public readonly array $active,
        public readonly array $inactive,
        public readonly string $total,
        public readonly bool $hasOnRequest,
    ) {}

    public function hasInactive(): bool
    {
        return $this->inactive !== [];
    }

    public function isEmpty(): bool
    {
        return $this->active === [] && $this->inactive === [];
    }
}
