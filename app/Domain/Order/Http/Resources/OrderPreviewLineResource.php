<?php

declare(strict_types=1);

namespace App\Domain\Order\Http\Resources;

use App\Domain\Catalog\Http\Resources\Product\ProductShortResource;
use App\Domain\Order\DTO\PreviewLineDTO;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read PreviewLineDTO $resource
 */
final class OrderPreviewLineResource extends JsonResource
{
    public function toArray($request): array
    {
        $line = $this->resource;

        return [
            'product_id'    => $line->productId,
            'product'       => $line->product
                ? new ProductShortResource($line->product)
                : null,
            'quantity'      => $line->quantity,
            'unit_price'    => $line->unitPrice,
            'unit_name'     => $line->priceListItem?->unit?->name,
            'subtotal'      => $line->subtotal,
            'is_on_request' => $line->isOnRequest,
            'reason'        => $line->reason?->value,
            'reason_label'  => $line->reason?->label(),
        ];
    }
}
