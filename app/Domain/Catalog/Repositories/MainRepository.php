<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Repositories;

use App\Domain\Catalog\Enums\ProductTagEnum;
use App\Domain\Catalog\Models\Tag;
use Illuminate\Support\Collection;

final class MainRepository
{
    public function getPopular(int $limit): Collection
    {
        $tag = $this->findTag(ProductTagEnum::POPULAR);

        if (!$tag) {
            return collect();
        }

        return $tag->products()
            ->active()
            ->orderByDesc('in_stock')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->with($this->withFrontendRelations())
            ->limit($limit)
            ->get();
    }

    public function getSale(int $limit): Collection
    {
        $tag = $this->findTag(ProductTagEnum::SALE);

        if (!$tag) {
            return collect();
        }

        return $tag->products()
            ->active()
            ->where('sale_percent', '>', 0)
            ->orderByDesc('in_stock')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->with($this->withFrontendRelations())
            ->limit($limit)
            ->get();
    }

    private function withFrontendRelations(): array
    {
        $region = app('currentRegion');
        $priceListId = $region?->current_price_list_id;

        return [
            'brand',
            'material',
            'media' => fn ($q) => $q->sorted(),
            'prices' => function ($q) use ($priceListId) {
                if (!$priceListId) {
                    $q->whereRaw('1=0');
                    return;
                }

                $q->where('price_list_id', $priceListId)
                    ->with('unit')
                    ->orderBy('unit_id');
            },
        ];
    }

    private function findTag(ProductTagEnum $tag): ?Tag
    {
        return Tag::query()
            ->where('slug', $tag->value)
            ->first();
    }
}
