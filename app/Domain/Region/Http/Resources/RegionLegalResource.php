<?php

declare(strict_types=1);

namespace App\Domain\Region\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domain\Region\Models\Region
 */
final class RegionLegalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->legal_name,
            'inn' => $this->legal_inn,
            'ogrn' => $this->legal_ogrn,
            'address' => $this->legal_address,
            'from_year' => $this->legal_from_year,
            'to_year' => $this->legal_to_year,
            'period' => $this->legal_period,
        ];
    }
}
