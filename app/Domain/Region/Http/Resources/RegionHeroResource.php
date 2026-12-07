<?php

declare(strict_types=1);

namespace App\Domain\Region\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domain\Region\Models\Region
 */
final class RegionHeroResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->hero_title,
            'description' => $this->hero_description,
        ];
    }
}
