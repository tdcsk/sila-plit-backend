<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\ProductGroup;

use App\Domain\Catalog\Models\ProductGroup;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ProductGroup
 */
final class ProductGroupHelperResource extends JsonResource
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
