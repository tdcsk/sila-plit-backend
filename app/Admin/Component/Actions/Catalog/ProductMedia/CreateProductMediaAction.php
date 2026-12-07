<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\ProductMedia;

use App\Domain\Catalog\Enums\ProductMediaType;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Services\Media\AttachmentService;
use Orchid\Attachment\Models\Attachment;
use Illuminate\Support\Facades\DB;

final class CreateProductMediaAction
{
    public function __construct(
        private readonly AttachmentService $attachments
    ) {}

    /**
     * @param Product $product
     * @param array{attachment_id?:int[]} $data
     */
    public function run(Product $product, array $data): void
    {
        $attachmentIds = array_values($data['attachment_id'] ?? []);

        if ($attachmentIds === []) {
            return;
        }

        DB::transaction(function () use ($product, $attachmentIds): void {
            $currentMaxOrder = (int) $product->media()->max('sort_order');

            $hasMainImage = $product->media()
                ->where('is_main', true)
                ->exists();

            foreach ($attachmentIds as $index => $attachmentId) {
                $attachment = Attachment::findOrFail($attachmentId);

                $isImage = $this->attachments->isImage($attachment);
                $isVideo = $this->attachments->isVideo($attachment);

                /** @var ProductMediaType $type */
                $type = match (true) {
                    $isVideo => ProductMediaType::VIDEO,
                    default  => ProductMediaType::IMAGE,
                };

                $isFirstImage = $isImage && !$hasMainImage;

                $product->media()->create([
                    'attachment_id' => $attachment->id,
                    'type'          => $isFirstImage
                        ? ProductMediaType::PREVIEW
                        : $type,
                    'is_main'       => $isFirstImage,
                    'sort_order'    => ++$currentMaxOrder,
                ]);

                if ($isFirstImage) {
                    $hasMainImage = true;
                }
            }
        });
    }
}
