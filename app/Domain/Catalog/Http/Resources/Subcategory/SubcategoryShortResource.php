<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Subcategory;

use App\Domain\Catalog\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Subcategory
 */
final class SubcategoryShortResource extends JsonResource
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
        ];
    }
}
