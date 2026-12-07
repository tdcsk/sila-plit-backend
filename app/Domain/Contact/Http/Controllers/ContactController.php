<?php

declare(strict_types=1);

namespace App\Domain\Contact\Http\Controllers;

use App\Domain\Contact\Http\Resources\ContactResource;
use App\Domain\Controller;
use App\Domain\Contact\Services\ContactService;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use RuntimeException;
use Throwable;

final class ContactController extends Controller
{
    public function __construct(
        private readonly ContactService $service,
    ) {}

    /**
     * GET /api/contact
     * Возвращает контакт текущего региона.
     */
    public function showCurrent(): JsonResponse
    {
        try {
            $contact = $this->service->getCurrentRegionContact();

            if (!$contact) {
                return ResponseHelper::success(
                    message: __('api.global.errors.not_found'),
                )->toJsonResponse();
            }

            return ResponseHelper::success(
                data: new ContactResource($contact),
            )->toJsonResponse();
        } catch (RuntimeException $exception) {
            report($exception);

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
