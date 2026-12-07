<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Controllers;

use App\Domain\Catalog\Http\Requests\Seo\EncodeFiltersRequest;
use App\Domain\Catalog\Services\Seo\SeoService;
use App\Domain\Controller;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Throwable;

final class SeoController extends Controller
{
    public function __construct(
        private readonly SeoService $service,
    ) {}

    /**
     * GET /api/catalog/sitemap
     */
    public function index(): JsonResponse
    {
        try {
            return ResponseHelper::success(
                data: $this->service->getCatalogMap(),
            )->toJsonResponse();
        } catch (Throwable $exception) {

            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }

    /**
     * POST /api/catalog/filters/encode
     *
     * body:
     * {
     *   "brands": ["nike","adidas"],
     *   "materials": ["leather"],
     *   "price_min": 100,
     *   "price_max": 500
     * }
     */
    public function encode(EncodeFiltersRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $slug = $this->service->encodeFilters(
                brandSlugs:    $data['brands']    ?? null,
                materialSlugs: $data['materials'] ?? null,
                priceMin:  $data['price_min']  ?? null,
                priceMax:  $data['price_max']  ?? null,
                lengthMin: $data['length_min'] ?? null,
                lengthMax: $data['length_max'] ?? null,
                widthMin:  $data['width_min']  ?? null,
                widthMax:  $data['width_max']  ?? null,
                depthMin:  $data['depth_min']  ?? null,
                depthMax:  $data['depth_max']  ?? null,
            );

            return ResponseHelper::success(
                data: ['slug' => $slug],
            )->toJsonResponse();
        } catch (Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }

    /**
     * GET /api/catalog/filters/decode/{slug}
     */
    public function decode(string $slug): JsonResponse
    {
        try {
            return ResponseHelper::success(
                data: $this->service->decodeFilters($slug),
            )->toJsonResponse();
        } catch (Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }
}
