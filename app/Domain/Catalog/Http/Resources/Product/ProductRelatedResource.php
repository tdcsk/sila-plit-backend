<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Product;

use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\Subcategory;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Product $resource
 */
final class ProductRelatedResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'items' => ProductShortResource::collection(
                $this->resource->relatedProducts
            ),
            'link' => new RelatedLinkResource(
                $this->buildLink()
            ),
        ];
    }

    private function buildLink(): array
    {
        /** @var Subcategory|null $subcategory */
        $subcategory = $this->resource->subcategories->first();

        if (!$subcategory) {
            return [
                'label' => __('enums.catalog.related.all_catalog'),
                'type'  => 'subcategory',
                'slug'  => '',
            ];
        }

        return [
            'label' => __('enums.catalog.related.all_of', [
                'name' => $subcategory->h1 ?? $subcategory->name,
            ]),
            'type' => 'subcategory',
            'slug' => $subcategory->slug,
        ];
    }
}
