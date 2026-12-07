<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Navigation;

use App\Domain\Catalog\Repositories\NavigationRepository;
use Illuminate\Support\Collection;

final class NavigationService
{
    public function __construct(
        private readonly NavigationRepository $repository,
    ) {}

    /**
     * Получить структуру навигации.
     *
     * @return array<string,mixed>
     */
    public function getNavigation(): Collection
    {
        return $this->repository->getNavigationTree();
    }
}
