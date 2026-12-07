<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Controllers;

use App\Domain\Catalog\Exceptions\CategoryNotFoundException;
use App\Domain\Catalog\Http\Requests\Category\ShowCategoryRequest;
use App\Domain\Catalog\Http\Resources\Category\CategoryResource;
use App\Domain\Catalog\Services\Category\CategoryService;
use App\Domain\Controller;
use App\Domain\Region\Http\Resources\RegionHelperResource;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Throwable;

final class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $service,
    ) {}

    /**
     * GET /api/categories
     */
    public function index(): JsonResponse
    {
        try {
            $regionHelper = null;

            if (app()->bound('currentRegion')) {
                $regionHelper = new RegionHelperResource(
                    app('currentRegion')
                );
            }

            return ResponseHelper::success(
                data: [
                    'helper' => $regionHelper,
                    'categories' => CategoryResource::collection(
                        $this->service->getAll()
                    ),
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
     * GET /api/categories/{slug}
     */
    public function show(ShowCategoryRequest $request): JsonResponse
    {
        $slug = (string) $request->validated('slug');

        try {
            $category = $this->service->getBySlug($slug);

            $regionHelper = null;

            if (app()->bound('currentRegion')) {
                $regionHelper = new RegionHelperResource(
                    app('currentRegion')
                );
            }

            return ResponseHelper::success(
                data: [
                    'helper' => $regionHelper,
                    'category' => new CategoryResource($category),
                ],
            )->toJsonResponse();
        } catch (CategoryNotFoundException $exception) {

            return ResponseHelper::error(
                message: $exception->getMessage(),
            )->toJsonResponse();
        } catch (Throwable $exception) {

            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }
}
