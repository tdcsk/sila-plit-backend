<?php

declare(strict_types=1);

namespace App\Helpers;

use Illuminate\Http\Request;

final class NetworkHelper
{
    /**
     * Получает реальный внешний IP клиента (с учётом прокси).
     */
    public static function getExternalIp(?Request $request = null): ?string
    {
        $request ??= request();

        $headers = $request->headers;

        // Cloudflare (самый приоритетный)
        if ($headers->has('CF-Connecting-IP')) {
            return trim((string) $headers->get('CF-Connecting-IP'));
        }

        // Nginx / reverse proxy
        if ($headers->has('X-Real-IP')) {
            return trim((string) $headers->get('X-Real-IP'));
        }

        // Стандартный X-Forwarded-For (берём первый IP)
        if ($headers->has('X-Forwarded-For')) {
            $ips = explode(',', (string) $headers->get('X-Forwarded-For'));
            return trim($ips[0]);
        }

        // Fastly / Akamai / Cloudflare legacy
        if ($headers->has('True-Client-IP')) {
            return trim((string) $headers->get('True-Client-IP'));
        }

        // fallback (может быть proxy)
        return $request->ip();
    }
}
