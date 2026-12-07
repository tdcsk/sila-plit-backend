<?php

declare(strict_types=1);

namespace App\Domain\Order\Http\Resources;

use App\Domain\Order\DTO\OrderPreviewDTO;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read OrderPreviewDTO $resource
 */
final class OrderPreviewResource extends JsonResource
{
    public function toArray($request): array
    {
        $dto = $this->resource;

        return [
            'active'         => OrderPreviewLineResource::collection(
                collect($dto->active)
            ),
            'inactive'       => OrderPreviewLineResource::collection(
                collect($dto->inactive)
            ),
            'total'          => $dto->total,
            'has_on_request' => $dto->hasOnRequest,
            'has_inactive'   => $dto->hasInactive(),
        ];
    }
}
