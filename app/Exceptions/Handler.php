<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Helpers\NetworkHelper;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [];

    /**
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Render an exception into an HTTP response.
     *
     * Важно:
     * - "чистые" ответы наружу
     * - "грязь" (контекст + стек) в логи
     */
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof AuthenticationException) {
            $this->logHttpException($request, $exception, Response::HTTP_UNAUTHORIZED);

            return response()->json([
                'success' => false,
                'message' => __('api.global.errors.unauthorized') ?: 'Неавторизован',
                'data'    => [],
            ], Response::HTTP_UNAUTHORIZED);
        }

        if ($exception instanceof RouteNotFoundException) {
            $this->logHttpException($request, $exception, Response::HTTP_NOT_FOUND);

            return response()->json([
                'success' => false,
                'message' => __('api.global.errors.route_not_found') ?: 'Маршрут не найден',
                'data'    => [],
            ], Response::HTTP_NOT_FOUND);
        }

        if ($exception instanceof ValidationException) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => $exception->getMessage(),
                    'data'    => [],
                    'errors'  => $exception->errors(),
                ], 422);
            }
        }

        $status = $this->resolveHttpStatus($exception);

        $this->logHttpException($request, $exception, $status);

        if ($this->isApiRequest($request)) {
            if ($status === Response::HTTP_NOT_FOUND) {
                return response()->json([
                    'success' => false,
                    'message' => __('api.global.errors.not_found') ?: 'Не найдено',
                    'data'    => [],
                ], Response::HTTP_NOT_FOUND);
            }

            if ($status >= 500) {
                return response()->json([
                    'success' => false,
                    'message' => __('api.global.errors.internal_server_error') ?: 'Внутренняя ошибка сервера',
                    'data'    => [],
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        }

        return parent::render($request, $exception);
    }

    public function register()
    {
        //
    }

    /**
     * Определяет, API ли запрос.
     */
    private function isApiRequest(Request $request): bool
    {
        return $request->expectsJson() || $request->is('api/*');
    }

    /**
     * Вытащить статус, если это HttpExceptionInterface, иначе 500.
     */
    private function resolveHttpStatus(Throwable $exception): int
    {
        if ($exception instanceof HttpExceptionInterface) {
            return $exception->getStatusCode();
        }

        return 500;
    }

    /**
     * Централизованное логирование "грязи".
     *
     * Правила:
     * - 404/401/403/409/... => warning (без огромной простыни)
     * - 500+ => error (со stack trace)
     */
    private function logHttpException(Request $request, Throwable $exception, int $status): void
    {
        $channel = 'api-errors';

        $context = [
            'status'    => $status,
            'method'    => $request->method(),
            'url'       => $request->fullUrl(),
            'ip'        => NetworkHelper::getExternalIp($request),
            'user_id'   => optional($request->user('api'))->id,
            'headers'   => $this->safeHeaders($request),
            'input'     => $this->buildInputSnapshot($request),
            'exception' => get_class($exception),
            'message'   => $exception->getMessage(),
            'raw'       => $request->getContent(),
        ];

        if ($status >= 500) {
            $context['trace'] = $this->trimString($exception->getTraceAsString(), 12000);
        }

        if ($status >= 500) {
            Log::channel($channel)->error('Unhandled exception', $context);
            return;
        }

        Log::channel($channel)->warning('HTTP exception', $context);
    }

    /**
     * Безопасный срез заголовков (НЕ логируем Authorization/Cookie и т.п.).
     *
     * @return array<string, mixed>
     */
    private function safeHeaders(Request $request): array
    {
        $headers = $request->headers->all();

        $allowed = [
            'user-agent',
            'accept',
            'content-type',
            'accept-language',
            'x-request-id',
            'x-forwarded-for',
        ];

        $out = [];

        foreach ($allowed as $name) {
            if (array_key_exists($name, $headers)) {
                $out[$name] = $headers[$name];
            }
        }

        return $out;
    }

    /**
     * Снимок входных данных + файлы (без raw body), с маскированием.
     *
     * @return array<string, mixed>
     */
    private function buildInputSnapshot(Request $request): array
    {
        $data = array_merge($request->query(), $request->post());

        if ($request->isJson()) {
            $data = array_merge($data, (array) $request->json()->all());
        }

        if ($files = $request->allFiles()) {
            $data['_files'] = collect($files)->map(function ($file) {
                if (is_array($file)) {
                    return collect($file)->map(fn ($f) => [
                        'name' => $f->getClientOriginalName(),
                        'size' => $f->getSize(),
                        'mime' => $f->getMimeType(),
                    ])->all();
                }

                return [
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            })->all();
        }

        $data = $this->maskSensitive($data);
        $data = $this->truncateDeep($data);

        return $data;
    }

    /**
     * Маскирование чувствительных полей.
     *
     * @param  array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function maskSensitive(array $data): array
    {
        $keysToMask = array_merge($this->dontFlash, [
            'token', 'api_token', 'authorization', 'auth',
            'password', 'password_confirmation', 'current_password',
            'secret', 'access_token', 'refresh_token',
            'signature', 'signaturevalue', 'sign',
            'card', 'pan', 'cvc', 'cvv',
        ]);

        $mask = function (&$item, $key) use (&$mask, $keysToMask): void {
            if (is_array($item)) {
                array_walk($item, $mask);
                return;
            }

            if (!is_string($key)) {
                return;
            }

            foreach ($keysToMask as $k) {
                if (stripos($key, (string) $k) !== false) {
                    $item = '******';
                    return;
                }
            }
        };

        array_walk($data, $mask);

        return $data;
    }

    /**
     * Ограничивает размер логируемых данных (чтобы логи не взрывались).
     *
     * @param  array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function truncateDeep(array $data): array
    {
        $maxDepth = 6;
        $maxItems = 200;

        $walk = function ($value, int $depth) use (&$walk, $maxDepth, $maxItems) {
            if ($depth > $maxDepth) {
                return '[trimmed_depth]';
            }

            if (is_string($value)) {
                return $this->trimString($value, 2000);
            }

            if (is_array($value)) {
                $out = [];
                $i = 0;

                foreach ($value as $k => $v) {
                    $i++;
                    if ($i > $maxItems) {
                        $out['[trimmed_items]'] = true;
                        break;
                    }
                    $out[$k] = $walk($v, $depth + 1);
                }

                return $out;
            }

            return $value;
        };

        /** @var array<string, mixed> */
        return $walk($data, 0);
    }

    private function trimString(string $value, int $maxLen): string
    {
        if (mb_strlen($value) <= $maxLen) {
            return $value;
        }

        return mb_substr($value, 0, $maxLen) . '…[trimmed]';
    }
}
