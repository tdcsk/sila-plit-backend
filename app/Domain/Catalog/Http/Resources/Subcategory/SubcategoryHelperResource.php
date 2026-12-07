<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Subcategory;

use App\Domain\Catalog\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Subcategory
 */
final class SubcategoryHelperResource extends JsonResource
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
