<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Controllers;

use App\Domain\Catalog\Http\Requests\Filter\FilterRequest;
use App\Domain\Catalog\Http\Resources\Brand\BrandResource;
use App\Domain\Catalog\Http\Resources\Material\MaterialResource;
use App\Domain\Catalog\Services\Filter\FilterService;
use App\Domain\Controller;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;

final class FilterController extends Controller
{
    public function __construct(
        private readonly FilterService $service,
    ) {}

    public function index(FilterRequest $request): JsonResponse
    {
        try {
            $filters = $this->service->getAll(
                slug: $request->slug(),
                model: $request->model(),
            );

            return ResponseHelper::success(
                data: [
                    'brands'     => BrandResource::collection($filters['brands']),
                    'materials'  => MaterialResource::collection($filters['materials']),
                    'dimensions' => $filters['dimensions'],
                    'price'      => $filters['price'],
                ],
            )->toJsonResponse();
        } catch (\Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }

    public function brands(FilterRequest $request): JsonResponse
    {
        try {
            return ResponseHelper::success(
                data: BrandResource::collection(
                    $this->service->getBrands(
                        slug: $request->slug(),
                        model: $request->model(),
                    )
                ),
            )->toJsonResponse();
        } catch (\Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }

    public function materials(FilterRequest $request): JsonResponse
    {
        try {
            return ResponseHelper::success(
                data: MaterialResource::collection(
                    $this->service->getMaterials(
                        slug: $request->slug(),
                        model: $request->model(),
                    )
                ),
            )->toJsonResponse();
        } catch (\Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }

    public function dimensions(FilterRequest $request): JsonResponse
    {
        try {
            return ResponseHelper::success(
                data: $this->service->getDimensions(
                    slug: $request->slug(),
                    model: $request->model(),
                ),
            )->toJsonResponse();
        } catch (\Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }

    public function price(FilterRequest $request): JsonResponse
    {
        try {
            return ResponseHelper::success(
                data: $this->service->getPrice(
                    slug: $request->slug(),
                    model: $request->model(),
                ),
            )->toJsonResponse();
        } catch (\Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }
}
