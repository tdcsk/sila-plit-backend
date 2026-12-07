<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\Models\Brand;
use Illuminate\Database\Eloquent\Collection;

final class BrandRepository
{
    /**
     * @return Collection<int, Brand>
     */
    public function getAllActive(): Collection
    {
        return Brand::query()
            ->active()
            ->sorted()
            ->get();
    }

    public function getByProductIds(array $productIds): Collection
    {
        if (empty($productIds)) {
            return new Collection();
        }

        return Brand::query()
            ->active()
            ->whereHas('products', fn ($q) =>
                $q->whereIn('products.id', $productIds)
            )
            ->sorted()
            ->get();
    }

    public function getByContext(string $slug, string $model): Collection
    {
        return Brand::query()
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
