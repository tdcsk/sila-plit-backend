<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Controllers;

use App\Domain\Catalog\Http\Requests\Product\ProductSearchRequest;
use App\Domain\Catalog\Http\Resources\Product\ProductShortResource;
use App\Domain\Catalog\Services\Product\ProductSearchService;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Throwable;

final class ProductSearchController
{
    public function __construct(
        private readonly ProductSearchService $search
    ) {}

    public function search(ProductSearchRequest $request): JsonResponse
    {
        try {
            $query = (string) $request->validated('query');
            $limit = (int) $request->validated('limit', 5);

            if ($query === '') {
                return ResponseHelper::success(
                    data: []
                )->toJsonResponse();
            }

            $products = $this->search->search(
                query: $query,
                limit: $limit,
            );

            return ResponseHelper::success(
                data: ProductShortResource::collection($products),
            )->toJsonResponse();
        } catch (Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('controller.catalog.search.failed')
            )->toJsonResponse();
        }
    }
}
