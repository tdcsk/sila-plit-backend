<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Controllers;

use App\Domain\Catalog\Http\Requests\Product\ProductListRequest;
use App\Domain\Catalog\Services\Product\ProductDetailService;
use App\Domain\Catalog\Services\Product\ProductListService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;

final class ProductController
{
    public function __construct(
        private readonly ProductListService $service,
        private readonly ProductDetailService $detailService,
    ) {}

    public function bySubcategory(
        string $slug,
        ProductListRequest $request
    ): JsonResponse {
        try {
            $result = $this->service->bySubcategoryForFrontend(
                slug: $slug,
                filter: $request->toDTO()
            );

            return ResponseHelper::success(
                data: $result
            )->toJsonResponse();

        } catch (\Throwable $e) {
            report($e);

            return ResponseHelper::error(
                message: __('controller.catalog.products.list_failed')
            )->toJsonResponse();
        }
    }

    public function byGroup(
        string $slug,
        ProductListRequest $request
    ): JsonResponse {
        try {
            $result = $this->service->byGroupForFrontend(
                slug: $slug,
                filter: $request->toDTO()
            );

            return ResponseHelper::success(
                data: $result
            )->toJsonResponse();

        } catch (\Throwable $e) {
            report($e);

            return ResponseHelper::error(
                message: __('controller.catalog.products.list_failed')
            )->toJsonResponse();
        }
    }

    public function show(string $slug, Request $request): JsonResponse
    {
        try {
            return ResponseHelper::success(
                data: $this->detailService->getBySlug(
                    slug: $slug,
                    groupSlug: $request->query('slug_group')
                )
            )->toJsonResponse();

        } catch (\Throwable $e) {
            report($e);

            return ResponseHelper::error(
                message: __('controller.catalog.products.detail_failed')
            )->toJsonResponse();
        }
    }
}
