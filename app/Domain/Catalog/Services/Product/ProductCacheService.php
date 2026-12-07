<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Product;

use Illuminate\Support\Facades\Cache;

final class ProductCacheService
{
    private const TTL = 300;
    private const VERSION_KEY = 'products:version';

    private function version(): int
    {
        return Cache::rememberForever(
            self::VERSION_KEY,
            fn () => 1
        );
    }

    public function bumpVersion(): void
    {
        Cache::increment(self::VERSION_KEY);
    }

    public function rememberList(
        int $regionId,
        string $type,
        string $slug,
        int $page,
        string $filtersHash,
        callable $callback
    ): mixed {
        $version = $this->version();

        $key = sprintf(
            'list:v%d:%d:%s:%s:%d:%s',
            $version,
            $regionId,
            $type,
            $slug,
            $page,
            $filtersHash
        );

        return Cache::remember($key, self::TTL, $callback);
    }

    public function rememberDetail(
        int $regionId,
        string $slug,
        ?string $groupSlug,
        callable $callback
    ): mixed {
        $version = $this->version();

        $key = sprintf(
            'detail:v%d:%d:%s:%s',
            $version,
            $regionId,
            $slug,
            $groupSlug ?: 'no_group'
        );

        return Cache::remember($key, self::TTL, $callback);
    }
}
