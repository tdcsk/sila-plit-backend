<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Subcategory;

use App\Domain\Catalog\Models\Subcategory;
use App\Domain\Catalog\Repositories\SubcategoryRepository;
use Illuminate\Support\Facades\DB;

final class ToggleSubcategoryAction
{
    public function __construct(
        private readonly SubcategoryRepository $repository,
    ) {}

    public function run(Subcategory $subcategory): Subcategory
    {
        return DB::transaction(function () use ($subcategory): Subcategory {
            $newState = !$subcategory->is_active;

            $this->repository->toggle($subcategory, $newState);
            $this->repository->updateTree($subcategory, $newState);

            return $subcategory->refresh();
        });
    }
}
