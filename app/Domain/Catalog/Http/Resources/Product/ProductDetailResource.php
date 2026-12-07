<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Product;

use App\Domain\Catalog\Enums\ProductMediaType;
use App\Domain\Catalog\Http\Resources\Brand\BrandResource;
use App\Domain\Catalog\Http\Resources\Category\CategoryResource;
use App\Domain\Catalog\Http\Resources\Material\MaterialResource;
use App\Domain\Catalog\Http\Resources\ProductDimension\ProductDimensionResource;
use App\Domain\Catalog\Http\Resources\ProductGroup\ProductGroupShortResource;
use App\Domain\Catalog\Http\Resources\Subcategory\SubcategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;

final class ProductDetailResource extends JsonResource
{
    public function toArray($request): array
    {
        $subcategory = $this->subcategories->first();
        $category = $subcategory?->category;
        $productGroup = $this->groups->first();

        return [
            'id'   => $this->id,
            'h1'   => $this->h1,
            'slug' => $this->slug,
            'sku'  => $this->sku,
            'in_stock' => (bool) $this->in_stock,
            'is_active' => (bool) $this->is_active,

            'category' => $category
                ? new CategoryResource($category)
                : null,

            'subcategory' => $subcategory
                ? new SubcategoryResource($subcategory)
                : null,

            'product_group' => $productGroup
                ? new ProductGroupShortResource($productGroup)
                : null,

            'brand'    => new BrandResource($this->brand),
            'material' => new MaterialResource($this->material),

            'sale_percent' => $this->sale_percent,

            'dimensions' => $this->whenLoaded('dimensions', fn () =>
                $this->dimensions
                    ? new ProductDimensionResource($this->dimensions)
                    : null
            ),

            'related' => $this->whenLoaded('relatedProducts', fn () =>
                new ProductRelatedResource($this)
            ),

            'prices' => PriceResource::collection(
                $this->whenLoaded('prices')
            ),

            'seo' => [
                'seo_title' => $this->seo_title,
                'seo_description' => $this->seo_description,
            ],

            'meta' => [
                'description' => $this->description,
                'short' => $this->meta
                    ->where('is_full', false)
                    ->map(fn ($m) => [
                        'key' => $m->key,
                        'value' => $m->value,
                    ])
                    ->values(),
                'full' => $this->meta
                    ->map(fn ($m) => [
                        'key' => $m->key,
                        'value' => $m->value,
                    ])
                    ->values(),
            ],

            'media' => [
                'preview' => $this->previewMedia()?->url
                    ?? $this->mainMedia()?->url,
                'main' => $this->mainMedia()?->url
                    ?? $this->previewMedia()?->url,
                'gallery' => $this->media
                    ->filter(fn ($m) =>
                        $m->type !== ProductMediaType::PREVIEW
                        && $m->is_main !== true
                    )
                    ->sortBy('sort_order')
                    ->map(fn ($m) => $m->url)
                    ->values(),
            ],
        ];
    }
}
