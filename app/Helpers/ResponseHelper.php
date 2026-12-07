<?php

namespace App\Helpers;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class ResponseHelper
 *
 * @package App\Helpers
 */
class ResponseHelper implements Responsable
{
    /** @var bool */
    private bool $success;

    /** @var array|object|null */
    private mixed $data;

    /** @var ?string */
    private ?string $message;

    /** @var ?array */
    private ?array $pagination;

    /**
     * Конструктор ResponseHelper.
     *
     * @param bool $success
     * @param string|null $message
     * @param array|null $pagination
     * @param array|object|null $data
     */
    public function __construct(
        bool $success,
        ?string $message,
        ?array $pagination,
        mixed $data = null,
    ) {
        $this->success = $success;
        $this->message = $message;
        $this->pagination = $pagination;
        $this->data = $data ?? [];
    }

    /**
     * Преобразует объект в JSON-ответ.
     *
     * @return JsonResponse
     */
    public function toJsonResponse(): JsonResponse
    {
        $response = [
            'success' => $this->success,
            'data' => $this->data,
        ];

        if ($this->message !== null) {
            $response['message'] = $this->message;
        }

        if ($this->pagination !== null) {
            $response['pagination'] = $this->pagination;
        }

        return response()->json($response)->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    /**
     * Создает успешный ответ.
     *
     * @param array|object|null $data
     * @param array|null $pagination
     * @param string|null $message
     * @return self
     */
    public static function success(
        mixed $data = null,
        array|null $pagination = null,
        string|null $message = null,
    ): self {
        return new self(
            success: true,
            message: $message,
            pagination: $pagination,
            data: $data,
        );
    }

    /**
     * Создает баннер ответ.
     *
     * @param array|object|null $data
     * @param array|null $pagination
     * @param string|null $message
     * @return self
     */
    public static function banner(
        mixed $data = null,
        array|null $pagination = null,
        string|null $message = null,
    ): self {
        return new self(
            success: false,
            message: $message,
            pagination: $pagination,
            data: $data,
        );
    }

    /**
     * Создает ответ с ошибкой.
     *
     * @param string $message
     * @param array $data
     * @return self
     */
    public static function error(string $message, array $data = []): self
    {
        return new self(
            success: false,
            message: $message,
            pagination: null,
            data: $data,
        );
    }

    /**
     * Создает HTTP-ответ, представляющий объект.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function toResponse($request): JsonResponse
    {
        return $this->toJsonResponse();
    }
}
