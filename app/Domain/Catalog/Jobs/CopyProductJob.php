<?php

namespace App\Domain\Catalog\Jobs;

use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\ProductMedia;
use App\Domain\Media\Services\MediaService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class CopyProductJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected int $subcategoryId,
        protected int $sourceProductId,
        protected int $copies
    ) {}

    public function handle(MediaService $mediaService): void
    {
        DB::transaction(function () use ($mediaService) {
            $source = Product::with([
                'media.attachment',
                'meta',
                'tags',
            ])->findOrFail($this->sourceProductId);

            for ($i = 0; $i < $this->copies; $i++) {
                $this->createCopy($source, $i, $mediaService);
            }
        });
    }

    protected function createCopy(Product $source, int $index, MediaService $mediaService): void
    {
        $copy = $source->replicate(['id', 'slug', 'sku', 'created_at', 'updated_at']);
        $copy->sku = (string) (time() . rand(10, 99));
        $copy->save();

        $copy->subcategories()->sync($this->subcategoryId);

        foreach ($source->media as $media) {
            $this->copyMedia($media, $copy, $mediaService);
        }

        foreach ($source->meta as $meta) {
            $newMeta = $meta->replicate(['id', 'product_id']);
            $copy->meta()->save($newMeta);
        }

        if ($source->tags->isNotEmpty()) {
            $copy->tags()->sync($source->tags->pluck('id'));
        }
    }

    protected function copyMedia(ProductMedia $sourceMedia, Product $targetProduct, MediaService $mediaService): void
    {
        $originalAttachment = $sourceMedia->attachment;
        if (!$originalAttachment) {
            return;
        }

        $disk = Storage::disk($originalAttachment->disk);
        $filePath = $originalAttachment->path . $originalAttachment->name . '.' . $originalAttachment->extension;
        if (!$disk->exists($filePath)) {
            return;
        }
        $absolutePath = $disk->path($filePath);

        $uploadedFile = new UploadedFile(
            $absolutePath,
            $originalAttachment->original_name,
            $originalAttachment->mime,
            null,
            true
        );

        $newAttachment = $mediaService->uploadImage($uploadedFile);

        $newMedia = $sourceMedia->replicate(['id', 'product_id', 'attachment_id']);
        $newMedia->attachment_id = $newAttachment->id;
        $newMedia->product_id = $targetProduct->id;
        $newMedia->save();
    }
}
