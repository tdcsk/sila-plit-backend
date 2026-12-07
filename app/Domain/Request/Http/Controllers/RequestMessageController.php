<?php

declare(strict_types=1);

namespace App\Domain\Request\Http\Controllers;

use App\Domain\Controller;
use App\Domain\Request\Http\Requests\CreateRequestMessageFormRequest;
use App\Domain\Request\Http\Resources\RequestMessageResource;
use App\Domain\Request\Services\RequestMessageService;
use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use Throwable;

final class RequestMessageController extends Controller
{
    public function __construct(
        private readonly RequestMessageService $service,
    ) {}

    /**
     * POST /api/request-messages
     */
    public function store(
        CreateRequestMessageFormRequest $request
    ): JsonResponse {
        try {
            $message = $this->service->create(
                $request->validated()
            );

            return ResponseHelper::success(
                data: new RequestMessageResource($message),
            )->toJsonResponse();
        } catch (Throwable $exception) {
            report($exception);

            return ResponseHelper::error(
                message: __('api.global.errors.internal_server_error'),
            )->toJsonResponse();
        }
    }
}
