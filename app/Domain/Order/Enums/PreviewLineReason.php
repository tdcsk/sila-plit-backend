<?php

declare(strict_types=1);

namespace App\Domain\Order\Enums;

enum PreviewLineReason: string
{
    case NOT_FOUND    = 'not_found';
    case INACTIVE     = 'inactive';
    case OUT_OF_STOCK = 'out_of_stock';
    case NO_PRICE     = 'no_price';

    public function label(): string
    {
        return __('enums.order.preview_reason.' . $this->value);
    }
}
