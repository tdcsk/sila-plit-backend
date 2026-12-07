<?php

declare(strict_types=1);

namespace App\Domain\Order\Http\Controllers;

use App\Domain\Order\DTO\CartItemDTO;
use App\Domain\Order\Exceptions\OrderHasInactiveItemsException;
use App\Domain\Order\Exceptions\OrderIsEmptyException;
use App\Domain\Order\Http\Requests\OrderPlaceRequest;
use App\Domain\Order\Http\Requests\OrderPreviewRequest;
use App\Domain\Order\Http\Resources\OrderPreviewResource;
use App\Domain\Order\Services\OrderCalculator;
use App\Domain\Order\Services\OrderService;
use App\Domain\Region\Models\Region;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;

final class OrderController
{
    public function __construct(
        private readonly OrderCalculator $calculator,
        private readonly OrderService    $service,
    ) {}

    public function preview(OrderPreviewRequest $request): JsonResponse
    {
        try {
            $region = $this->region();

            if ($region === null) {
                return ResponseHelper::error(
                    message: __('controller.order.region_missing')
                )->toJsonResponse();
            }

            $items = CartItemDTO::collection(
                $request->validated('items')
            );

            $preview = $this->calculator->calculate($region, $items);

            return ResponseHelper::success(
                data: (new OrderPreviewResource($preview))->resolve($request)
            )->toJsonResponse();

        } catch (\Throwable $e) {
            report($e);

            return ResponseHelper::error(
                message: __('controller.order.preview_failed')
            )->toJsonResponse();
        }
    }

    public function place(OrderPlaceRequest $request): JsonResponse
    {
        try {
            $region = $this->region();

            if ($region === null) {
                return ResponseHelper::error(
                    message: __('controller.order.region_missing')
                )->toJsonResponse();
            }

            $order = $this->service->place($region, $request->validated());

            return ResponseHelper::success(
                data: [
                    'id' => $order->id,
                ],
                message: __('controller.order.success')
            )->toJsonResponse();

        } catch (OrderIsEmptyException) {
            return ResponseHelper::error(
                message: __('controller.order.empty')
            )->toJsonResponse();

        } catch (OrderHasInactiveItemsException $e) {
            return ResponseHelper::error(
                message: __('controller.order.has_inactive'),
                data: (new OrderPreviewResource($e->preview))->resolve($request)
            )->toJsonResponse();

        } catch (\Throwable $e) {
            report($e);

            return ResponseHelper::error(
                message: __('controller.order.store_failed')
            )->toJsonResponse();
        }
    }

    private function region(): ?Region
    {
        return app()->has('currentRegion')
            ? app('currentRegion')
            : null;
    }
}
