<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\Models\ProductGroup;

final class ProductGroupRepository
{
    /**
     * @return array<int,string>
     */
    public function getAllSlug(): array
    {
        return ProductGroup::query()
            ->active()
            ->pluck('slug')
            ->toArray();
    }

    public function getAllFullSlug(): array
    {
        return ProductGroup::query()
            ->active()
            ->with(['subcategory.category'])
            ->get()
            ->map(function ($group) {
                if (!$group->subcategory || !$group->subcategory->category) {
                    return null;
                }

                return implode('/', [
                    $group->subcategory->category->slug,
                    $group->subcategory->slug,
                    $group->slug,
                ]);
            })
            ->filter()
            ->values()
            ->toArray();
    }
}
