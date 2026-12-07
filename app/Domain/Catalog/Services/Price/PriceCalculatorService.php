<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Price;

final class PriceCalculatorService
{
    public function calculate(
        float $basePrice,
        int $salePercent
    ): float {
        if ($salePercent <= 0) {
            return round($basePrice, 2);
        }

        $discounted = $basePrice * (1 - $salePercent / 100);

        return round($discounted, 2);
    }
}
