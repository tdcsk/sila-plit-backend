<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Popular;

use App\Domain\Catalog\Enums\ProductTagEnum;
use App\Domain\Catalog\Models\Tag;

final class RemovePopularProductAction
{
    public function execute(int $productId): void
    {
        $tag = Tag::query()
            ->where('slug', ProductTagEnum::POPULAR->value)
            ->firstOrFail();

        $tag->products()->detach($productId);
    }
}
