<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Product;

use App\Domain\Catalog\Http\Resources\Unit\UnitResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class PriceResource extends JsonResource
{
    public function toArray($request): array
    {
        $base = $this->price !== null ? (float) $this->price : null;

        $baseRounded = $base !== null
            ? (int) round($base, 0, PHP_ROUND_HALF_UP)
            : null;

        $finalRounded = $this->final_price !== null
            ? (int) round((float) $this->final_price, 0, PHP_ROUND_HALF_UP)
            : $baseRounded;

        return [
            'unit' => new UnitResource($this->whenLoaded('unit')),
            'price' => $finalRounded,
            'base_price' => $baseRounded,
            'is_on_request' => (bool) $this->is_on_request,
        ];
    }
}
