<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\ProductDimension;

use App\Domain\Catalog\Models\ProductDimension;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read ProductDimension $resource
 */
final class ProductDimensionResource extends JsonResource
{
    public function toArray($request): array
    {
        $d = $this->resource;

        return [
            'length' => new DimensionAxisResource([
                'from' => $d->length_from,
                'to'   => $d->length_to,
                'unit' => $d->lengthUnit,
            ]),
            'width' => new DimensionAxisResource([
                'from' => $d->width_from,
                'to'   => $d->width_to,
                'unit' => $d->widthUnit,
            ]),
            'depth' => new DimensionAxisResource([
                'from' => $d->depth_from,
                'to'   => $d->depth_to,
                'unit' => $d->depthUnit,
            ]),
        ];
    }
}
