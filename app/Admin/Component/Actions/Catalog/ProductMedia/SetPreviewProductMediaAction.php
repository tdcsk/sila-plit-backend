<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\ProductMedia;

use App\Domain\Catalog\Models\ProductMedia;
use App\Domain\Catalog\Enums\ProductMediaType;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class SetPreviewProductMediaAction
{
    public function run(ProductMedia $media): void
    {
        if ($media->type === ProductMediaType::VIDEO) {
            throw new RuntimeException('Video cannot be preview');
        }

        DB::transaction(function () use ($media): void {
            $media->product->media()
                ->where('type', ProductMediaType::PREVIEW)
                ->update(['type' => ProductMediaType::IMAGE]);

            $media->update([
                'type' => ProductMediaType::PREVIEW,
            ]);
        });
    }
}
