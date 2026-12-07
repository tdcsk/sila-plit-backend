<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Sale;

use App\Domain\Catalog\Enums\ProductTagEnum;
use App\Domain\Catalog\Models\Tag;

final class RemoveSaleProductAction
{
    public function execute(int $productId): void
    {
        $tag = Tag::query()
            ->where('slug', ProductTagEnum::SALE->value)
            ->first();

        if (!$tag) {
            return;
        }

        $tag->products()->detach($productId);
    }
}
