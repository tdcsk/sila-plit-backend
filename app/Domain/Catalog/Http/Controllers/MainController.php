<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Controllers;

use App\Domain\Catalog\Http\Requests\Main\MainRequest;
use App\Domain\Catalog\Http\Resources\Product\ProductShortResource;
use App\Domain\Catalog\Services\Main\MainService;
use App\Domain\Controller;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Throwable;

final class MainController extends Controller
{
    public function __construct(
        private readonly MainService $service,
    ) {}

    /**
     * GET /api/main
     */
    public function index(MainRequest $request): JsonResponse
    {
        try {
            $limit = $request->limit();

            $data = $this->service->getAll($limit);

            return ResponseHelper::success(
                data: [
                    'popular' => ProductShortResource::collection($data['popular']),
                    'sale'    => ProductShortResource::collection($data['sale']),
                ],
            )->toJsonResponse();
        } catch (Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }

    /**
     * GET /api/main/popular
     */
    public function popular(MainRequest $request): JsonResponse
    {
        try {
            $limit = $request->limit();

            return ResponseHelper::success(
                data: ProductShortResource::collection(
                    $this->service->getPopular($limit)
                ),
            )->toJsonResponse();
        } catch (Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }

    /**
     * GET /api/main/sale
     */
    public function sale(MainRequest $request): JsonResponse
    {
        try {
            $limit = $request->limit();

            return ResponseHelper::success(
                data: ProductShortResource::collection(
                    $this->service->getSale($limit)
                ),
            )->toJsonResponse();
        } catch (Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }
}
