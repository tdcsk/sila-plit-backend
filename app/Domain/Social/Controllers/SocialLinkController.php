<?php

declare(strict_types=1);

namespace App\Domain\Social\Controllers;

use App\Domain\Controller;
use App\Domain\Social\Resources\SocialLinkResource;
use App\Domain\Social\Services\SocialLinkService;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;

/**
 * Контроллер публичного списка социальных ссылок.
 *
 * Предоставляет эндпоинт для получения активных социальных ссылок,
 * которые отображаются на сайте (например, в футере или на страницах контактов).
 */
class SocialLinkController extends Controller
{
    public function __construct(
        private readonly SocialLinkService $service,
    ) {}

    /**
     * Получение списка активных социальных ссылок.
     *
     * Эндпоинт:
     * - GET /api/v1/social-links
     *
     * @return JsonResponse JSON-ответ с коллекцией социальных ссылок.
     */
    public function index(): JsonResponse
    {
        $links = $this->service->getActive();

        return ResponseHelper::success(
            data: SocialLinkResource::collection($links),
        )->toJsonResponse();
    }
}
