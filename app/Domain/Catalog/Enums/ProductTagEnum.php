<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Enums;

enum ProductTagEnum: string
{
    case POPULAR = 'popular';
    case SALE    = 'sale';

    /**
     * Человекочитаемое название типа.
     */
    public function label(): string
    {
        return __('enums.products.tags.' . $this->value);
    }

    public function isSystem(): bool
    {
        return true;
    }
}
