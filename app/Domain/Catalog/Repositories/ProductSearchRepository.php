<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\Models\Product;
use Illuminate\Support\Collection;

final class ProductSearchRepository
{
    public function search(string $query, int $limit): Collection
    {
        $region = app('currentRegion');
        $priceListId = $region?->current_price_list_id;

        $ids = Product::search($query)
            ->where('is_active', true)
            ->take($limit * 4)
            ->keys();

        if ($ids->isEmpty()) {
            return collect();
        }

        $products = Product::query()
            ->whereIn('id', $ids)
            ->with([
                'brand',
                'material',
                'media',
                'prices' => function ($q) use ($priceListId) {
                    if (!$priceListId) {
                        $q->whereRaw('1=0');
                        return;
                    }

                    $q->where('price_list_id', $priceListId)
                    ->with('unit');
                },
                'prices.unit',
            ])
            ->get();

        $ordered = $products
            ->sortBy(fn ($p) => $ids->search($p->id))
            ->partition(fn ($p) => (bool) $p->in_stock);

        return $ordered
            ->flatten(1)
            ->take($limit)
            ->values();
    }
}
