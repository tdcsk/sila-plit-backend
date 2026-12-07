<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\Models\Category;
use Illuminate\Database\Eloquent\Collection;

final class NavigationRepository
{
    /**
     * Получить дерево навигации каталога.
     *
     * Только активные категории,
     * у которых есть активные подкатегории,
     * а у подкатегорий есть активные товары.
     *
     * @return Collection<int, Category>
     */
    public function getNavigationTree(): Collection
    {
        return Category::query()
            ->active()
            ->sorted()
            ->whereHas('subcategories', function ($subcategoryQuery) {
                $subcategoryQuery
                    ->active()
                    ->whereHas('products', function ($productQuery) {
                        $productQuery->active();
                    });
            })
            ->with([
                'subcategories' => function ($subcategoryQuery) {
                    $subcategoryQuery
                        ->active()
                        ->sorted()
                        ->whereHas('products', function ($productQuery) {
                            $productQuery->active();
                        })
                        ->with([
                            'productGroups' => function ($groupQuery) {
                                $groupQuery
                                    ->active()
                                    ->sorted()
                                    ->whereHas('products', function ($productQuery) {
                                        $productQuery->active();
                                    });
                            },
                        ]);
                },
            ])
            ->get();
    }
}
