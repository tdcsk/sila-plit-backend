<?php

declare(strict_types=1);

namespace App\Domain\Order\Repositories;

use App\Domain\Order\DTO\OrderPreviewDTO;
use App\Domain\Order\DTO\PreviewLineDTO;
use App\Domain\Order\Models\Order;
use App\Domain\Region\Models\Region;

final class OrderRepository
{
    public function create(
        Region $region,
        string $name,
        string $phone,
        ?string $comment,
        string $total,
        bool $hasOnRequest,
        ?array $meta = null,
    ): Order {
        return Order::query()->create([
            'region_id'      => $region->id,
            'name'           => $name,
            'phone'          => $phone,
            'comment'        => $comment,
            'total_amount'   => $total,
            'has_on_request' => $hasOnRequest,
            'meta'           => $meta,
        ]);
    }

    /**
     * Сохраняет только активные позиции (inactive отсекаются на уровне сервиса).
     */
    public function saveLines(Order $order, OrderPreviewDTO $preview): void
    {
        $now = now();
        $rows = [];

        foreach ($preview->active as $line) {
            $rows[] = $this->lineToRow($order, $line, $now);
        }

        if ($rows !== []) {
            $order->items()->insert($rows);
        }
    }

    private function lineToRow(Order $order, PreviewLineDTO $line, $now): array
    {
        $product = $line->product;
        $price   = $line->priceListItem;

        return [
            'order_id'      => $order->id,
            'product_id'    => $line->productId,
            'unit_id'       => $price?->unit_id,
            'product_h1'    => $product?->h1 ?? '',
            'product_sku'   => $product?->sku ?? '',
            'unit_name'     => $price?->unit?->name,
            'unit_price'    => $line->unitPrice,
            'quantity'      => $line->quantity,
            'subtotal'      => $line->subtotal ?? 0,
            'is_on_request' => $line->isOnRequest,
            'created_at'    => $now,
            'updated_at'    => $now,
        ];
    }
}
