<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Subcategory;

use App\Domain\Catalog\Http\Resources\Category\CategoryShortResource;
use App\Domain\Catalog\Http\Resources\ProductGroup\ProductGroupShortResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domain\Catalog\Models\Subcategory
 */
final class SubcategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'h1' => $this->h1,
            'slug' => $this->slug,
            'seo' => new SubcategorySeoResource($this),
            'preview' => $this->preview_image,
            'sort_order' => $this->sort_order,
            'category' => new CategoryShortResource($this->category),
            'product_groups' => ProductGroupShortResource::collection(
                $this->whenLoaded('activeProductGroups')
            ),
        ];
    }
}
