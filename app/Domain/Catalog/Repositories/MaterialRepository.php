<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\Models\Material;
use Illuminate\Database\Eloquent\Collection;

final class MaterialRepository
{
    /**
     * @return Collection<int, Material>
     */
    public function getAllActive(): Collection
    {
        return Material::query()
            ->active()
            ->sorted()
            ->get();
    }

    public function getByProductIds(array $productIds): Collection
    {
        if (empty($productIds)) {
            return new Collection();
        }

        return Material::query()
            ->active()
            ->whereHas('products', fn ($q) =>
                $q->whereIn('products.id', $productIds)
            )
            ->sorted()
            ->get();
    }

    public function getByContext(string $slug, string $model): Collection
    {
        return Material::query()
            ->active()
            ->sorted()
            ->whereHas('products', function ($q) use ($slug, $model) {
                match ($model) {
                    'subcategory' =>
                        $q->whereHas('subcategories',
                            fn ($sq) => $sq->where('slug', $slug)
                        ),
                    'group' =>
                        $q->whereHas('groups',
                            fn ($sq) => $sq->where('slug', $slug)
                        ),
                };
            })
            ->distinct()
            ->get();
    }
}
