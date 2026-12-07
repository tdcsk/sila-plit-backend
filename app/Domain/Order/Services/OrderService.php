<?php

declare(strict_types=1);

namespace App\Domain\Order\Services;

use App\Domain\Order\DTO\CartItemDTO;
use App\Domain\Order\Exceptions\OrderHasInactiveItemsException;
use App\Domain\Order\Exceptions\OrderIsEmptyException;
use App\Domain\Order\Jobs\SendOrderNotificationJob;
use App\Domain\Order\Models\Order;
use App\Domain\Order\Repositories\OrderRepository;
use App\Domain\Region\Models\Region;
use Illuminate\Support\Facades\DB;

/**
 * @param array{
 *   name: string,
 *   phone: string,
 *   comment?: ?string,
 *   items: array<int, array{
 *       product_id: int,
 *       unit_id: int,
 *       quantity: int
 *   }>
 * } $data
 *
 * @throws OrderHasInactiveItemsException
 * @throws OrderIsEmptyException
 */
final class OrderService
{
    public function __construct(
        private readonly OrderRepository $repository,
        private readonly OrderCalculator $calculator,
    ) {}

    /**
     * @param array{
     *   name: string,
     *   phone: string,
     *   comment?: ?string,
     *   items: array<int, array{product_id: int, quantity: int}>
     * } $data
     *
     * @throws OrderHasInactiveItemsException
     * @throws OrderIsEmptyException
     */
    public function place(Region $region, array $data): Order
    {
        $items   = CartItemDTO::collection($data['items']);
        $preview = $this->calculator->calculate($region, $items);

        if ($preview->isEmpty()) {
            throw new OrderIsEmptyException();
        }

        if ($preview->hasInactive()) {
            throw new OrderHasInactiveItemsException($preview);
        }

        return DB::transaction(function () use ($region, $data, $preview) {
            $order = $this->repository->create(
                region: $region,
                name: (string) $data['name'],
                phone: (string) $data['phone'],
                comment: $data['comment'] ?? null,
                total: $preview->total,
                hasOnRequest: $preview->hasOnRequest,
            );

            $this->repository->saveLines($order, $preview);

            SendOrderNotificationJob::dispatch($order->id);

            return $order;
        });
    }
}
