<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Category;

use App\Domain\Catalog\Models\Category;
use App\Domain\Catalog\Repositories\CategoryRepository;
use Illuminate\Support\Facades\DB;

final class ToggleCategoryAction
{
    public function __construct(
        private readonly CategoryRepository $repository,
    ) {}

    public function run(Category $category): Category
    {
        return DB::transaction(function () use ($category): Category {
            $newState = !$category->is_active;

            $this->repository->toggle($category, $newState);
            $this->repository->updateTree($category, $newState);

            return $category->refresh();
        });
    }
}
