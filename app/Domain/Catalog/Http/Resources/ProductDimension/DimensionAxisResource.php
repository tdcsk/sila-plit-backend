<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\ProductDimension;

use App\Domain\Catalog\Http\Resources\Unit\UnitResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Одна ось размера: от/до + единица измерения.
 *
 * @property-read array{
 *   from: ?string,
 *   to: ?string,
 *   unit: ?\App\Domain\Catalog\Models\Unit
 * } $resource
 */
final class DimensionAxisResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'from' => $this->resource['from'],
            'to'   => $this->resource['to'],
            'unit' => $this->resource['unit']
                ? new UnitResource($this->resource['unit'])
                : null,
        ];
    }
}
