<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Product;

use Illuminate\Http\Resources\Json\JsonResource;

final class RelatedLinkResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'label' => $this->resource['label'],
            'type'  => $this->resource['type'],
            'slug'  => $this->resource['slug'],
        ];
    }
}
