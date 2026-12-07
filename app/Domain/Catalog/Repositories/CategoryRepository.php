<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\Models\Category;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\ProductGroup;
use Illuminate\Database\Eloquent\Collection;

final class CategoryRepository
{
    public function toggle(Category $category, bool $state): void
    {
        $category->update(['is_active' => $state]);
    }

    public function updateTree(Category $category, bool $state): void
    {
        $subcategoryIds = $category->subcategories()->pluck('id');

        $category->subcategories()->update(['is_active' => $state]);

        if ($subcategoryIds->isEmpty()) {
            return;
        }

        if ($state === false) {
            Product::query()
                ->whereHas('subcategories', function ($q) use ($subcategoryIds) {
                    $q->whereIn('subcategories.id', $subcategoryIds);
                })
                ->whereDoesntHave('subcategories', function ($q) {
                    $q->where('is_active', true);
                })
                ->update(['is_active' => false]);
        }

        if ($state === true) {
            Product::query()
                ->whereHas('subcategories', function ($q) use ($subcategoryIds) {
                    $q->whereIn('subcategories.id', $subcategoryIds)
                      ->where('is_active', true);
                })
                ->update(['is_active' => true]);
        }

        ProductGroup::query()
            ->whereIn('subcategory_id', $subcategoryIds)
            ->update(['is_active' => $state]);
    }

    /**
     * Получить slug всех активных категорий.
     *
     * @return array<int,string>
     */
    public function getAllSlug(): array
    {
        return Category::query()
            ->active()
            ->pluck('slug')
            ->toArray();
    }

    /**
     * Получить все активные категории.
     *
     * @return Collection<int, Category>
     */
    public function getAllActive(): Collection
    {
        return Category::query()
            ->active()
            ->sorted()
            ->whereHas('activeSubcategories', function ($subQuery) {
                $subQuery->whereHas('products', function ($productQuery) {
                        $productQuery->active();
                    });
            })
            ->with([
                'activeSubcategories' => function ($subQuery) {
                    $subQuery->whereHas('products', fn ($q) => $q->active())
                        ->with([
                            'activeProductGroups'
                        ]);
                }
            ])
            ->get();
    }

    /**
     * Найти категорию по slug.
     */
    public function findBySlug(string $slug): ?Category
    {
        return Category::query()
            ->active()
            ->where('slug', $slug)
            ->whereHas('activeSubcategories', function ($subQuery) {
                $subQuery->whereHas('products', fn ($q) => $q->active());
            })
            ->with([
                'activeSubcategories' => function ($subQuery) {
                    $subQuery->whereHas('products', fn ($q) => $q->active())
                        ->with('activeProductGroups');
                }
            ])
            ->first();
    }
}
