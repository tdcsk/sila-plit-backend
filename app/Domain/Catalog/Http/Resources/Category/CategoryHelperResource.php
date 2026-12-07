<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Category;

use App\Domain\Catalog\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Category
 */
final class CategoryHelperResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array<string,mixed>
     */
    public function toArray($request): array
    {
        return [
            'title' => $this->helper_title,
            'description' => $this->helper_description,
            'list' => $this->helper_list,
        ];
    }
}
