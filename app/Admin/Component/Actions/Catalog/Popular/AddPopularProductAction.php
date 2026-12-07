<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Popular;

use App\Domain\Catalog\Enums\ProductTagEnum;
use App\Domain\Catalog\Models\Tag;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class AddPopularProductAction
{
    private const LIMIT = 15;

    public function execute(array $productIds): void
    {
        DB::transaction(function () use ($productIds) {
            $tag = Tag::query()->firstOrCreate(
                ['slug' => ProductTagEnum::POPULAR->value],
                [
                    'title'     => ProductTagEnum::POPULAR->label(),
                    'is_system' => true,
                ]
            );

            $currentCount = $tag->products()->count();

            if ($currentCount >= self::LIMIT) {
                throw new RuntimeException(
                    __('platform.catalog.popular.errors.limit')
                );
            }

            $availableSlots = self::LIMIT - $currentCount;

            $idsToAdd = array_slice($productIds, 0, $availableSlots);

            $tag->products()->syncWithoutDetaching($idsToAdd);
        });
    }
}
