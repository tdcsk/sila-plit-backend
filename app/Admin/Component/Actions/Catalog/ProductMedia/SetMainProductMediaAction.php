<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\ProductMedia;

use App\Domain\Catalog\Models\ProductMedia;
use App\Domain\Catalog\Enums\ProductMediaType;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class SetMainProductMediaAction
{
    public function run(ProductMedia $media): void
    {
        if ($media->type === ProductMediaType::VIDEO) {
            throw new RuntimeException('Video cannot be main media');
        }

        DB::transaction(function () use ($media): void {
            $media->product->media()
                ->where('is_main', true)
                ->update(['is_main' => false]);

            $media->update([
                'is_main' => true,
            ]);
        });
    }
}
