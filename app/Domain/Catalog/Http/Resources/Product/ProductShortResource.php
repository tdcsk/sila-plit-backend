<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Product;

use App\Domain\Catalog\Http\Resources\Brand\BrandResource;
use App\Domain\Catalog\Http\Resources\Material\MaterialResource;
use App\Domain\Catalog\Http\Resources\ProductDimension\ProductDimensionResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class ProductShortResource extends JsonResource
{
    public function toArray($request): array
    {
        $preview = $this->previewMedia()?->url ?? $this->mainMedia()?->url;

        return [
            'id'    => $this->id,
            'h1'    => $this->h1,
            'slug'  => $this->slug,
            'sku'   => $this->sku,
            'in_stock' => (bool) $this->in_stock,
            'is_active' => (bool) $this->is_active,
            'brand'    => new BrandResource($this->brand),
            'material' => new MaterialResource($this->material),
            'image' => $preview,
            'sale_percent' => $this->sale_percent,
            'dimensions' => $this->whenLoaded('dimensions', fn () =>
                $this->dimensions
                    ? new ProductDimensionResource($this->dimensions)
                    : null
            ),
            'prices' => PriceResource::collection(
                $this->whenLoaded('prices')
                    ? $this->prices
                        ->filter(function ($p) {
                            if ((bool)$p->is_on_request) {
                                return true;
                            }

                            if ($p->price === null) {
                                return false;
                            }

                            return (float)$p->price > 0;
                        })
                        ->values()
                    : collect()
            ),
        ];
    }
}
