<?php

declare(strict_types=1);

namespace App\Domain\Region\Repositories;

use App\Domain\Region\Models\Region;
use Illuminate\Database\Eloquent\Collection;

final class RegionRepository
{
    private function query()
    {
        return Region::query()
            ->with('contact');
    }

    /**
     * Получить все активные регионы.
     */
    public function getAllActive(): Collection
    {
        return $this->query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Найти регион по коду.
     */
    public function findByCode(string $code): ?Region
    {
        return $this->query()
            ->where('code', $code)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Получить регион по умолчанию.
     */
    public function getDefault(): ?Region
    {
        return $this->query()
            ->where('is_default', true)
            ->where('is_active', true)
            ->first();
    }
}
