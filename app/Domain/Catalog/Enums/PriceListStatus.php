<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Enums;

enum PriceListStatus: string
{
    case DRAFT = 'draft';
    case PROCESSING = 'processing';
    case ACTIVE = 'active';
    case FAILED = 'failed';

    /**
     * Человекочитаемое название типа.
     */
    public function label(): string
    {
        return __('enums.price_lists.types.' . $this->value);
    }

    public function isFinal(): bool
    {
        return match ($this) {
            self::ACTIVE,
            self::FAILED => true,
            default => false,
        };
    }

    public function isProcessing(): bool
    {
        return $this === self::PROCESSING;
    }
}
