<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Sale;

use App\Domain\Catalog\Enums\ProductTagEnum;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\Tag;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class AddSaleProductAction
{
    private const LIMIT = 15;

    public function execute(array $productIds): void
    {
        DB::transaction(function () use ($productIds) {
            $tag = Tag::query()->firstOrCreate(
                ['slug' => ProductTagEnum::SALE->value],
                [
                    'title'     => ProductTagEnum::SALE->label(),
                    'is_system' => true,
                ]
            );

            $currentCount = $tag->products()->count();

            if ($currentCount >= self::LIMIT) {
                throw new RuntimeException(
                    __('platform.catalog.sale.errors.limit')
                );
            }

            $availableSlots = self::LIMIT - $currentCount;

            $idsToAdd = array_slice($productIds, 0, $availableSlots);

            $validIds = Product::query()
                ->whereIn('id', $idsToAdd)
                ->where('sale_percent', '>', 0)
                ->pluck('id')
                ->toArray();

            if (empty($validIds)) {
                throw new RuntimeException(
                    __('platform.catalog.sale.errors.no_discount')
                );
            }

            $tag->products()->syncWithoutDetaching($validIds);
        });
    }
}
