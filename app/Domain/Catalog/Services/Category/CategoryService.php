<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Category;

use App\Domain\Catalog\Models\Category;
use App\Domain\Catalog\Repositories\CategoryRepository;
use App\Domain\Catalog\Exceptions\CategoryNotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Throwable;

final class CategoryService
{
    public function __construct(
        private readonly CategoryRepository $repository,
    ) {}

    /**
     * @return Collection<int, Category>
     *
     * @throws Throwable
     */
    public function getAll(): Collection
    {
        try {
            return $this->repository->getAllActive();
        } catch (Throwable $exception) {
            report($exception);

            throw new \RuntimeException(
                __('services.catalog.category.index_failed')
            );
        }
    }

    /**
     * @throws CategoryNotFoundException
     * @throws Throwable
     */
    public function getBySlug(string $slug): Category
    {
        try {
            $category = $this->repository->findBySlug($slug);

            if ($category === null) {
                throw new CategoryNotFoundException(
                    __('services.catalog.category.not_found')
                );
            }

            return $category;
        } catch (CategoryNotFoundException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            throw new \RuntimeException(
                __('services.catalog.category.show_failed')
            );
        }
    }
}
