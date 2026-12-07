<?php

declare(strict_types=1);

namespace App\Domain\Region\Services;

use App\Domain\Region\Models\Region;
use App\Domain\Region\Repositories\RegionRepository;
use Illuminate\Database\Eloquent\Collection;

final class RegionApiService
{
    public function __construct(
        private readonly RegionRepository $regionRepository,
    ) {}

    /**
     * Получить список всех активных регионов.
     */
    public function getAll(): Collection
    {
        return $this->regionRepository->getAllActive();
    }

    /**
     * Получить текущий регион.
     * Регион должен быть установлен middleware.
     */
    public function getCurrent(): Region
    {
        if (app()->bound('currentRegion')) {
            return app('currentRegion');
        }

        $defaultRegion = $this->regionRepository->getDefault();

        if ($defaultRegion === null) {
            throw new \RuntimeException(__('services.region.errors.default_not_configured'));
        }

        return $defaultRegion;
    }

    /**
     * Получить регион по коду.
     */
    public function getByCode(string $code): ?Region
    {
        return $this->regionRepository->findByCode($code);
    }
}
