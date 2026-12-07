<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\Models\Unit;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;

final class CatalogRangeRepository
{
    /**
     * Диапазон размеров по оси в контексте.
     * Возвращает {min, max, unit} для доминирующей единицы измерения по этой оси.
     *
     * @return array{min: float, max: float, unit: Unit}|null
     */
    public function dimensionRange(
        string $axis,
        ?string $contextSlug,
        ?string $contextModel,
    ): ?array {
        $fromCol = "{$axis}_from";
        $toCol   = "{$axis}_to";
        $unitCol = "{$axis}_unit_id";

        $systemUnit = Unit::system();

        if (!$systemUnit) {
            return null;
        }

        $range = $this->baseQuery($contextSlug, $contextModel)
            ->whereNotNull("product_dimensions.{$fromCol}")
            ->where("product_dimensions.{$unitCol}", $systemUnit->id)
            ->selectRaw(
                "MIN(product_dimensions.{$fromCol}) as min_value, " .
                "MAX(COALESCE(product_dimensions.{$toCol}, product_dimensions.{$fromCol})) as max_value"
            )
            ->first();

        if (!$range || $range->min_value === null) {
            return null;
        }

        return [
            'min' => (float) $range->min_value,
            'max' => (float) $range->max_value,
            'unit' => $systemUnit,
        ];
    }

    /**
     * Диапазон цен в контексте с учётом активного прайса региона.
     *
     * @return array{min: float, max: float}|null
     */
    public function priceRange(
        ?string $contextSlug,
        ?string $contextModel,
    ): ?array {
        $region = app('currentRegion');

        if (!$region || !$region->current_price_list_id) {
            return null;
        }

        $query = DB::table('price_list_items')
            ->join('products', 'products.id', '=', 'price_list_items.product_id')
            ->where('products.is_active', true)
            ->where('price_list_items.price_list_id', $region->current_price_list_id)
            ->where('price_list_items.is_on_request', false)
            ->whereNotNull('price_list_items.price')
            ->where('price_list_items.price', '>', 0);

        $this->applyContext($query, $contextSlug, $contextModel);

        $range = $query
            ->selectRaw(
                'MIN(price_list_items.price) as min_value, ' .
                'MAX(price_list_items.price) as max_value'
            )
            ->first();

        if (!$range || $range->min_value === null) {
            return null;
        }

        return [
            'min' => (float) $range->min_value,
            'max' => (float) $range->max_value,
        ];
    }

    /**
     * Базовый запрос: активные товары в контексте + JOIN с dimensions.
     */
    private function baseQuery(?string $contextSlug, ?string $contextModel): QueryBuilder
    {
        $query = DB::table('product_dimensions')
            ->join('products', 'products.id', '=', 'product_dimensions.product_id')
            ->where('products.is_active', true);

        $this->applyContext($query, $contextSlug, $contextModel);

        return $query;
    }

    /**
     * Ограничение по подкатегории/группе.
     */
    private function applyContext(
        QueryBuilder $query,
        ?string $slug,
        ?string $model,
    ): void {
        if (!$slug || !$model) {
            return;
        }

        match ($model) {
            'subcategory' => $query->whereExists(function ($sub) use ($slug) {
                $sub->select(DB::raw(1))
                    ->from('product_subcategory')
                    ->join('subcategories', 'subcategories.id', '=', 'product_subcategory.subcategory_id')
                    ->whereColumn('product_subcategory.product_id', 'products.id')
                    ->where('subcategories.slug', $slug);
            }),

            'group' => $query->whereExists(function ($sub) use ($slug) {
                $sub->select(DB::raw(1))
                    ->from('product_group_product')
                    ->join('product_groups', 'product_groups.id', '=', 'product_group_product.product_group_id')
                    ->whereColumn('product_group_product.product_id', 'products.id')
                    ->where('product_groups.slug', $slug);
            }),

            default => null,
        };
    }
}
