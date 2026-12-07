<?php

declare(strict_types=1);

namespace App\Domain\Region\Http\Resources;

use App\Domain\Contact\Http\Resources\ContactResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domain\Region\Models\Region
 */
final class RegionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'slug'       => $this->slug,
            'code'       => $this->code,
            'name'       => $this->name,
            'is_active'  => $this->is_active,
            'is_default' => $this->is_default,
            'sort_order' => $this->sort_order,
            'hero_block' => new RegionHeroResource($this),
            'legal_info' => new RegionLegalResource($this),
            'contact'    => new ContactResource($this->contact),
        ];
    }
}
