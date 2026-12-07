<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\ProductMedia;

use App\Domain\Catalog\Enums\ProductMediaType;
use App\Domain\Catalog\Models\ProductMedia;
use Illuminate\Support\Facades\DB;
use Orchid\Attachment\Models\Attachment;

final class DeleteProductMediaAction
{
    public function run(ProductMedia $media): void
    {
        DB::transaction(function () use ($media): void {

            /** @var Attachment|null $attachment */
            $attachment = $media->attachment;

            $media->delete();

            if ($attachment) {
                $attachment->delete();
            }

            if ($media->is_main) {
                $replacement = $media->product->media()
                    ->where('type', '!=', 'video')
                    ->orderBy('sort_order')
                    ->first();

                if ($replacement) {
                    $replacement->update([
                        'is_main' => true,
                        'type'    => ProductMediaType::PREVIEW,
                    ]);
                }
            }
        });
    }
}
