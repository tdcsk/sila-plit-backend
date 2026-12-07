<?php

declare(strict_types=1);

namespace App\Domain\Catalog\DTO;

final class DimensionFilterDTO
{
    public function __construct(
        public readonly ?float $from,
        public readonly ?float $to,
        public readonly ?string $unitSlug,
    ) {}

    public function isEmpty(): bool
    {
        return $this->from === null
            && $this->to === null
            && $this->unitSlug === null;
    }
}
