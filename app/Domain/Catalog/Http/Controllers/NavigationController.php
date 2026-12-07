<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Controllers;

use App\Domain\Catalog\Http\Resources\Navigation\CategoryNavigationResource;
use App\Domain\Catalog\Services\Navigation\NavigationService;
use App\Domain\Controller;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Throwable;

final class NavigationController extends Controller
{
    public function __construct(
        private readonly NavigationService $service,
    ) {}

    /**
     * GET /api/catalog/navigation
     */
    public function index(): JsonResponse
    {
        try {
            return ResponseHelper::success(
                data: [
                    'categories' => CategoryNavigationResource::collection(
                        $this->service->getNavigation()
                    ),
                ],
            )->toJsonResponse();
        } catch (Throwable $exception) {

            report($exception);

            return ResponseHelper::error(
                message: __('controller.catalog.navigation.failed'),
            )->toJsonResponse();
        }
    }
}
