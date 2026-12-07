<?php

declare(strict_types=1);

namespace App\Domain\Region\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domain\Region\Models\Region
 */
final class RegionHelperResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->helper_title,
            'description' => $this->helper_description,
            'list' => $this->helper_list,
        ];
    }
}
