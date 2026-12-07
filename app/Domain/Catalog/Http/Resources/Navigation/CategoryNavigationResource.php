<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Navigation;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domain\Catalog\Models\Category
 */
final class CategoryNavigationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'   => $this->id,
            'slug' => $this->slug,
            'h1'   => $this->h1,
            'subcategories' => SubcategoryNavigationResource::collection(
                $this->whenLoaded('subcategories')
            ),
        ];
    }
}
