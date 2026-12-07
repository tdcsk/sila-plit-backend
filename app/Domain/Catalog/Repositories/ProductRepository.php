<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\DTO\DimensionFilterDTO;
use App\Domain\Catalog\DTO\ProductFilterDTO;
use App\Domain\Catalog\Models\PriceListItem;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\ProductGroup;
use App\Domain\Catalog\Models\Subcategory;
use App\Domain\Catalog\Models\Unit;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

final class ProductRepository
{
    /**
     * @return array<int,string>
     */
    public function getAllSlug(): array
    {
        return Product::query()
            ->active()
            ->pluck('slug')
            ->toArray();
    }

    public function getIdsByContext(string $slug, string $model): array
    {
        $query = Product::query()->active();

        match ($model) {
            'subcategory' => $query->whereHas('subcategories',
                fn ($q) => $q->where('slug', $slug)
            ),

            'group' => $query->whereHas('groups',
                fn ($q) => $q->where('slug', $slug)
            ),

            default => null,
        };

        return $query->pluck('products.id')->toArray();
    }

    public function getPrice(Product $product, Unit $unit): ?PriceListItem
    {
        $region = app('currentRegion');

        if (!$region || !$region->current_price_list_id) {
            return null;
        }

        return PriceListItem::query()
            ->where('price_list_id', $region->current_price_list_id)
            ->where('product_id', $product->id)
            ->where('unit_id', $unit->id)
            ->first();
    }

    public function bySubcategorySlug(
        string $slug,
        ProductFilterDTO $filter
    ): LengthAwarePaginator {
        $query = Product::query()
            ->active()
            ->whereHas('subcategories', fn ($q) =>
                $q->where('slug', $slug)
            );

        return $this->applyFilters($query, $filter)
            ->paginate($filter->perPage, page: $filter->page);
    }

    public function byGroupSlug(
        string $slug,
        ProductFilterDTO $filter
    ): LengthAwarePaginator {
        $query = Product::query()
            ->active()
            ->whereHas('groups', fn ($q) =>
                $q->where('slug', $slug)
            );

        return $this->applyFilters($query, $filter)
            ->paginate($filter->perPage, page: $filter->page);
    }

    private function applyFilters(
        Builder $query,
        ProductFilterDTO $filter
    ): Builder {
        $with = [
            'brand',
            'material',
            'media' => fn ($q) => $q->sorted(),
            'dimensions' => fn ($q) => $q->with(['lengthUnit', 'widthUnit', 'depthUnit']),
        ];

        $this->withRegionPrices($with);

        $query->with($with);

        // Цена
        if ($filter->priceMin !== null || $filter->priceMax !== null) {
            $region = app('currentRegion');

            $query->whereHas('prices', function ($q) use ($filter, $region) {
                if (!$region || !$region->current_price_list_id) {
                    $q->whereRaw('1 = 0');
                    return;
                }

                $q->where('price_list_id', $region->current_price_list_id)
                    ->where('is_on_request', false)
                    ->whereNotNull('price')
                    ->where('price', '>', 0);

                if ($filter->priceMin !== null) {
                    $q->where('price', '>=', $filter->priceMin);
                }

                if ($filter->priceMax !== null) {
                    $q->where('price', '<=', $filter->priceMax);
                }
            });
        }

        // Бренды
        if ($filter->brandSlugs) {
            $query->whereHas('brand', fn ($q) =>
                $q->whereIn('slug', $filter->brandSlugs)
            );
        }

        // Материалы
        if ($filter->materialSlugs) {
            $query->whereHas('material', fn ($q) =>
                $q->whereIn('slug', $filter->materialSlugs)
            );
        }

        // Размеры
        $this->applyDimensionFilter($query, 'length', $filter->length);
        $this->applyDimensionFilter($query, 'width',  $filter->width);
        $this->applyDimensionFilter($query, 'depth',  $filter->depth);

        // Сортировка по наличию
        $query->orderBy('in_stock', $filter->inStockFirst ? 'desc' : 'asc');

        // Вторичная сортировка
        if ($filter->sort === 'alphabet_asc') {
            $query->orderBy('h1');
        } elseif ($filter->sort === 'alphabet_desc') {
            $query->orderByDesc('h1');
        } else {
            $query->orderBy('sort_order')->orderBy('id');
        }

        return $query;
    }

    /**
     * Фильтр по одной оси размеров (length / width / depth).
     * Логика — overlap диапазонов с учётом того, что _to у товара может быть null (фикс. размер).
     *
     * Если у пользователя from/to не заданы — соответствующее условие пропускается.
     * Если пользователь задал только unit — фильтруем только по единице измерения и наличию данных.
     */
    private function applyDimensionFilter(
        Builder $query,
        string $axis,
        ?DimensionFilterDTO $dim,
    ): void {
        if ($dim === null || $dim->isEmpty()) {
            return;
        }

        $fromCol = "product_dimensions.{$axis}_from";
        $toCol   = "product_dimensions.{$axis}_to";
        $unitCol = "product_dimensions.{$axis}_unit_id";

        $query->whereHas('dimensions', function ($q) use ($fromCol, $toCol, $unitCol, $dim) {
            $q->whereNotNull($fromCol);

            if ($dim->unitSlug !== null) {
                $q->whereExists(function ($sub) use ($unitCol, $dim) {
                    $sub->select(DB::raw(1))
                        ->from('units')
                        ->whereColumn('units.id', $unitCol)
                        ->where('units.slug', $dim->unitSlug);
                });
            }

            // Верхняя граница пользователя: нижняя граница товара не должна её превышать
            if ($dim->to !== null) {
                $q->where($fromCol, '<=', $dim->to);
            }

            // Нижняя граница пользователя: верхняя граница товара не должна её не достигать
            // COALESCE — потому что у фиксированного размера _to = null, используем _from
            if ($dim->from !== null) {
                $q->where(
                    DB::raw("COALESCE({$toCol}, {$fromCol})"),
                    '>=',
                    $dim->from
                );
            }
        });
    }

    public function findBySlugForFrontend(
        string $slug,
        ?string $groupSlug = null
    ): Product {
        $with = [
            'brand',
            'material',
            'media' => fn ($q) => $q->sorted()->with('attachment'),
            'meta'  => fn ($q) => $q->sorted(),
            'dimensions' => fn ($q) => $q->with(['lengthUnit', 'widthUnit', 'depthUnit']),
            'subcategories' => fn ($q) =>
                $q->active()
                    ->sorted()
                    ->with([
                        'category' => fn ($categoryQuery) => $categoryQuery->active(),
                    ]),
            'groups' => function ($q) use ($groupSlug) {
                if (!$groupSlug) {
                    $q->whereRaw('1 = 0');
                    return;
                }

                $q->active()->where('slug', $groupSlug);
            },
        ];

        $pricesLoader = $this->withRegionPrices($with);

        $with['relatedProducts'] = function ($q) use ($pricesLoader) {
            $q->active()
                ->with([
                    'brand',
                    'material',
                    'media' => fn ($mq) => $mq->sorted(),
                    'dimensions' => fn ($dq) => $dq->with([
                        'lengthUnit', 'widthUnit', 'depthUnit',
                    ]),
                    'prices' => $pricesLoader,
                ]);
        };

        return Product::query()
            ->where('slug', $slug)
            ->active()
            ->with($with)
            ->firstOrFail();
    }

    private function withRegionPrices(array &$with): \Closure
    {
        $region = app('currentRegion');

        $loader = function ($q) use ($region) {
            if (!$region || !$region->current_price_list_id) {
                $q->whereRaw('1 = 0');
                return;
            }

            $q->where('price_list_id', $region->current_price_list_id)
                ->where(function ($query) {
                    $query->where('is_on_request', true)
                        ->orWhere(function ($sub) {
                            $sub->whereNotNull('price')
                                ->where('price', '>', 0);
                        });
                })
                ->with('unit')
                ->orderBy('unit_id');
        };

        $with['prices'] = $loader;

        return $loader;
    }

    public function findSubcategoryBySlugForFrontend(string $slug): ?Subcategory
    {
        return Subcategory::query()
            ->active()
            ->where('slug', $slug)
            ->first();
    }

    public function findProductGroupBySlugForFrontend(string $slug): ?ProductGroup
    {
        return ProductGroup::query()
            ->active()
            ->where('slug', $slug)
            ->first();
    }
}
