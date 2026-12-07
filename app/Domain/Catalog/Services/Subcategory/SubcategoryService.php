<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Subcategory;

use App\Domain\Catalog\Models\Subcategory;
use App\Domain\Catalog\Repositories\SubcategoryRepository;
use App\Domain\Catalog\Exceptions\SubcategoryNotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Throwable;

final class SubcategoryService
{
    public function __construct(
        private readonly SubcategoryRepository $repository,
    ) {}

    /**
     * @return Collection<int, \App\Domain\Catalog\Models\Subcategory>
     *
     * @throws Throwable
     */
    public function getByCategorySlug(string $slug): Collection
    {
        try {
            return $this->repository
                ->getByCategorySlug($slug);
        } catch (Throwable $exception) {
            report($exception);

            throw new \RuntimeException(
                __('services.catalog.subcategory.index_failed')
            );
        }
    }

    /**
     * @throws SubcategoryNotFoundException
     * @throws Throwable
     */
    public function getBySlug(string $slug): Subcategory
    {
        try {
            $subcategory = $this->repository->findBySlug($slug);

            if ($subcategory === null) {
                throw new SubcategoryNotFoundException(
                    __('services.catalog.subcategory.not_found')
                );
            }

            return $subcategory;
        } catch (SubcategoryNotFoundException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            throw new \RuntimeException(
                __('services.catalog.subcategory.show_failed')
            );
        }
    }
}
