<?php

declare(strict_types=1);

namespace App\Domain\Request\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Domain\Request\Models\RequestMessage
 */
final class RequestMessageResource extends JsonResource
{
    /**
     * @return array<string,mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'type' => $this->type->value,
            'type_label' => $this->type->label(),
            'meta' => $this->meta,
            'created_at' => $this->created_at,
        ];
    }
}
