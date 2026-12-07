<?php

declare(strict_types=1);

namespace App\Domain\Social\Services;

use App\Domain\Social\Repositories\SocialLinkRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Сервис управления социальными ссылками.
 *
 * Отвечает за получение активных социальных ссылок с использованием кеширования,
 * а также очистку кеша при изменении данных.
 */
class SocialLinkService
{
    private const CACHE_KEY = 'social.links.active';

    public function __construct(
        private readonly SocialLinkRepository $repository,
    ) {}

    /**
     * Получить список активных социальных ссылок.
     *
     * Данные кешируются бессрочно и обновляются только вручную через clearCache().
     *
     * @return Collection<int, SocialLink> Коллекция отсортированных активных ссылок.
     */
    public function getActive(): Collection
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return $this->repository->getActiveOrdered();
        });
    }

    /**
     * Очистить кеш активных социальных ссылок.
     *
     * Вызывается после изменения данных (создание, обновление, удаление).
     *
     * @return void
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
