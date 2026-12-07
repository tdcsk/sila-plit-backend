<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\ProductGroup;
use App\Domain\Catalog\Models\Subcategory;
use Illuminate\Database\Eloquent\Collection;

final class SubcategoryRepository
{
    public function toggle(Subcategory $subcategory, bool $state): void
    {
        $subcategory->update(['is_active' => $state]);
    }

    public function updateTree(Subcategory $subcategory, bool $state): void
    {
        if ($state === false) {
            Product::query()
                ->whereHas('subcategories', function ($q) use ($subcategory) {
                    $q->where('subcategories.id', $subcategory->id);
                })
                ->whereDoesntHave('subcategories', function ($q) {
                    $q->where('is_active', true);
                })
                ->update(['is_active' => false]);
        }

        if ($state === true) {
            Product::query()
                ->whereHas('subcategories', function ($q) use ($subcategory) {
                    $q->where('subcategories.id', $subcategory->id)
                      ->where('is_active', true);
                })
                ->update(['is_active' => true]);
        }

        ProductGroup::query()
            ->where('subcategory_id', $subcategory->id)
            ->update(['is_active' => $state]);
    }

    /**
     * @return array<int,string>
     */
    public function getAllSlug(): array
    {
        return Subcategory::query()
            ->active()
            ->pluck('slug')
            ->toArray();
    }

    public function getAllFullSlug(): array
    {
        return Subcategory::query()
            ->active()
            ->with('category')
            ->get()
            ->map(fn ($subcategory) =>
                $subcategory->category->slug . '/' . $subcategory->slug
            )
            ->toArray();
    }

    /**
     * Получить активные подкатегории по slug категории.
     *
     * @return Collection<int, Subcategory>
     */
    public function getByCategorySlug(string $categorySlug): Collection
    {
        return Subcategory::query()
            ->active()
            ->sorted()
            ->whereHas('category', function ($query) use ($categorySlug) {
                $query->where('slug', $categorySlug)
                    ->where('is_active', true);
            })
            ->whereHas('products', function ($query) {
                $query->active();
            })
            ->with([
                'category',
                'activeProductGroups',
            ])
            ->get();
    }

    /**
     * Найти подкатегорию по slug.
     */
    public function findBySlug(string $slug): ?Subcategory
    {
        return Subcategory::query()
            ->active()
            ->where('slug', $slug)
            ->whereHas('products', fn ($q) => $q->active())
            ->with([
                'category',
                'activeProductGroups',
            ])
            ->first();
    }
}
