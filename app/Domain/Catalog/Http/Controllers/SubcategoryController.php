<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Controllers;

use App\Domain\Controller;
use App\Domain\Catalog\Exceptions\SubcategoryNotFoundException;
use App\Domain\Catalog\Http\Requests\Category\ShowCategoryRequest;
use App\Domain\Catalog\Http\Requests\Subcategory\ShowSubcategoryRequest;
use App\Domain\Catalog\Http\Resources\Category\CategoryHelperResource;
use App\Domain\Catalog\Http\Resources\Subcategory\SubcategoryResource;
use App\Domain\Catalog\Services\Subcategory\SubcategoryService;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Throwable;

final class SubcategoryController extends Controller
{
    public function __construct(
        private readonly SubcategoryService $service,
    ) {}

    /**
     * GET /api/subcategories
     */
    public function index(
        ShowCategoryRequest $request
    ): JsonResponse {
        $slug = (string) $request->validated('slug');

        try {
            $subcategories = $this->service
                ->getByCategorySlug($slug);

            $category = $subcategories->first()?->category;

            return ResponseHelper::success(
                data: [
                    'helper' => $category
                        ? new CategoryHelperResource($category)
                        : null,
                    'subcategories' => SubcategoryResource::collection(
                        $subcategories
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
     * GET /api/subcategories/{slug}
     */
    public function show(
        ShowSubcategoryRequest $request
    ): JsonResponse {
        $slug = (string) $request->validated('slug');

        try {
            $subcategory = $this->service->getBySlug($slug);

            $helper = null;

            if ($subcategory->category !== null) {
                $helper = new CategoryHelperResource(
                    $subcategory->category
                );
            }

            return ResponseHelper::success(
                data: [
                    'helper' => $helper,
                    'subcategory' => new SubcategoryResource(
                        $subcategory
                    ),
                ],
            )->toJsonResponse();
        } catch (SubcategoryNotFoundException $exception) {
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
