<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Category;

use App\Domain\Catalog\Http\Resources\Subcategory\SubcategoryShortResource;
use App\Domain\Catalog\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Category
 */
final class CategoryResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array<string,mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'h1' => $this->h1,
            'slug' => $this->slug,
            'seo' => new CategorySeoResource($this),
            'helper' => new CategoryHelperResource($this),
            'preview' => $this->preview_image,
            'sort_order' => $this->sort_order,
            'subcategories' => SubcategoryShortResource::collection(
                $this->whenLoaded('activeSubcategories')
            ),
        ];
    }
}
