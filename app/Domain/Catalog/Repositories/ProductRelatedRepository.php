<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\Models\Product;
use Illuminate\Support\Collection;

final class ProductRelatedRepository
{
    /**
     * @return array<string, mixed> контекст поиска: subcategory, groups, dimensions
     */
    public function resolveContext(Product $product): array
    {
        $product->loadMissing([
            'subcategories' => fn ($q) => $q->active(),
            'groups' => fn ($q) => $q->active(),
            'dimensions',
        ]);

        return [
            'subcategory' => $product->subcategories->first(),
            'group' => $product->groups->first(),
            'dimensions' => $product->dimensions,
        ];
    }

    /**
     * Шаг 1: та же серия (группа или подкатегория), тот же размер листа, другие толщины.
     *
     * @param int[] $excludeIds
     */
    public function sameSeriesOtherDepth(
        Product $product,
        array $context,
        array $excludeIds,
        int $thinnerLimit,
        int $thickerLimit,
    ): Collection {
        $dim = $context['dimensions'];

        if (!$dim || $dim->length_from === null || $dim->width_from === null || $dim->depth_from === null) {
            return collect();
        }

        $thinner = $this->baseQueryInSeries($context, $excludeIds, $dim)
            ->where('product_dimensions.depth_from', '<', $dim->depth_from)
            ->orderByDesc('product_dimensions.depth_from')
            ->limit($thinnerLimit)
            ->get();

        $thicker = $this->baseQueryInSeries(
            $context,
            [...$excludeIds, ...$thinner->pluck('id')->all()],
            $dim
        )
            ->where('product_dimensions.depth_from', '>', $dim->depth_from)
            ->orderBy('product_dimensions.depth_from')
            ->limit($thickerLimit)
            ->get();

        return $thinner->concat($thicker);
    }

    /**
     * Шаг 2: другая группа (или соседняя подкатегория), тот же размер + толщина.
     *
     * @param int[] $excludeIds
     */
    public function alternativeSameSize(
        Product $product,
        array $context,
        array $excludeIds,
        int $limit,
    ): Collection {
        $dim = $context['dimensions'];

        if (!$dim || $dim->length_from === null || $dim->width_from === null || $dim->depth_from === null) {
            return collect();
        }

        $subcategory = $context['subcategory'];
        $group = $context['group'];

        if (!$subcategory) {
            return collect();
        }

        $query = Product::query()
            ->active()
            ->whereNotIn('products.id', $excludeIds)
            ->join('product_dimensions', 'product_dimensions.product_id', '=', 'products.id')
            ->where('product_dimensions.length_from', $dim->length_from)
            ->where('product_dimensions.width_from',  $dim->width_from)
            ->where('product_dimensions.depth_from',  $dim->depth_from)
            ->where('product_dimensions.length_unit_id', $dim->length_unit_id)
            ->where('product_dimensions.width_unit_id',  $dim->width_unit_id)
            ->where('product_dimensions.depth_unit_id',  $dim->depth_unit_id)
            ->select('products.*');

        if ($group) {
            // Есть группа, ищем в той же подкатегории, но не в этой группе
            $query
                ->whereHas('subcategories', fn ($q) => $q->where('subcategories.id', $subcategory->id))
                ->whereDoesntHave('groups', fn ($q) => $q->where('product_groups.id', $group->id));
        } else {
            // Группы нет, ищем в соседней подкатегории той же категории
            $query->whereHas('subcategories', function ($q) use ($subcategory) {
                $q->where('subcategories.id', '!=', $subcategory->id)
                    ->where('category_id', $subcategory->category_id)
                    ->where('is_active', true);
            });
        }

        return $query->orderBy('products.sort_order')->limit($limit)->get();
    }

    /**
     * Шаг 3: добор из той же серии — ближайшие по толщине, любой размер листа.
     *
     * @param int[] $excludeIds
     */
    public function sameSeriesByDepthProximity(
        Product $product,
        array $context,
        array $excludeIds,
        int $limit,
    ): Collection {
        $dim = $context['dimensions'];

        if (!$dim || $dim->depth_from === null) {
            return collect();
        }

        $query = Product::query()
            ->active()
            ->whereNotIn('products.id', $excludeIds)
            ->join('product_dimensions', 'product_dimensions.product_id', '=', 'products.id')
            ->whereNotNull('product_dimensions.depth_from')
            ->where('product_dimensions.depth_unit_id', $dim->depth_unit_id)
            ->select('products.*');

        $this->scopeToSeries($query, $context);

        return $query
            ->orderByRaw('ABS(product_dimensions.depth_from - ?)', [$dim->depth_from])
            ->orderBy('products.sort_order')
            ->limit($limit)
            ->get();
    }

    /**
     * Базовый запрос: в серии + матч по размеру листа (для шага 1).
     */
    private function baseQueryInSeries(array $context, array $excludeIds, $dim)
    {
        $query = Product::query()
            ->active()
            ->whereNotIn('products.id', $excludeIds)
            ->join('product_dimensions', 'product_dimensions.product_id', '=', 'products.id')
            ->where('product_dimensions.length_from', $dim->length_from)
            ->where('product_dimensions.width_from',  $dim->width_from)
            ->where('product_dimensions.length_unit_id', $dim->length_unit_id)
            ->where('product_dimensions.width_unit_id',  $dim->width_unit_id)
            ->where('product_dimensions.depth_unit_id',  $dim->depth_unit_id)
            ->select('products.*');

        $this->scopeToSeries($query, $context);

        return $query;
    }

    /**
     * Ограничение "в пределах серии": группа приоритетнее, иначе подкатегория.
     */
    private function scopeToSeries($query, array $context): void
    {
        $group = $context['group'];
        $subcategory = $context['subcategory'];

        if ($group) {
            $query->whereHas('groups', fn ($q) => $q->where('product_groups.id', $group->id));
            return;
        }

        if ($subcategory) {
            $query->whereHas('subcategories', fn ($q) => $q->where('subcategories.id', $subcategory->id));
        }
    }
}
