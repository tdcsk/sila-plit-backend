<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Category;

use App\Domain\Catalog\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Category
 */
final class CategorySeoResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array<string,mixed>
     */
    public function toArray($request): array
    {
        return [
            'title' => $this->seo_title,
            'description' => $this->seo_description,
        ];
    }
}
