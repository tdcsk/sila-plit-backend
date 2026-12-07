<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Resources\Unit;

use Illuminate\Http\Resources\Json\JsonResource;

final class UnitResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
        ];
    }
}
