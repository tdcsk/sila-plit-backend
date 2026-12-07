<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Subcategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domain\Catalog\Models\Subcategory
 */
final class SubcategorySeoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->seo_title,
            'description' => $this->seo_description,
        ];
    }
}
