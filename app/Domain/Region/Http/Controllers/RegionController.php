<?php

declare(strict_types=1);

namespace App\Domain\Region\Http\Controllers;

use App\Domain\Controller;
use App\Domain\Region\Http\Requests\ShowRegionRequest;
use App\Domain\Region\Http\Resources\RegionResource;
use App\Domain\Region\Services\RegionApiService;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

final class RegionController extends Controller
{
    public function __construct(
        private readonly RegionApiService $service,
    ) {}

    /**
     * GET /api/regions
     */
    public function index(): JsonResponse
    {
        try {
            return ResponseHelper::success(
                data: RegionResource::collection($this->service->getAll()),
            )->toJsonResponse();
        } catch (Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }

    /**
     * GET /api/regions/current
     * Определяется через middleware SetRegionFromHeader
     */
    public function current(Request $request): JsonResponse
    {
        try {
            $region = $this->service->getCurrent($request);

            return ResponseHelper::success(
                data: new RegionResource($region),
            )->toJsonResponse();
        } catch (Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }

    /**
     * GET /api/regions/{code}
     */
    public function show(ShowRegionRequest $request): JsonResponse
    {
        try {
            $region = $this->service->getByCode($request->getCode());

            if (!$region) {
                return ResponseHelper::success(
                    message: __('controller.region.errors.default_not_configured'),
                )->toJsonResponse();
            }

            return ResponseHelper::success(
                data: new RegionResource($region),
            )->toJsonResponse();
        } catch (Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }
}
