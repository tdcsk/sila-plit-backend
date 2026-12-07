<?php

namespace App\Domain\Media\Services;

use Illuminate\Support\Facades\Storage;
use Orchid\Attachment\Models\Attachment;
use Intervention\Image\ImageManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Orchid\Attachment\File as OrchidFile;

class MediaService
{
    public function __construct(
        private readonly ImageManager $imageManager,
    ) {}

    public function optimizeAttachment(Attachment $attachment): void
    {
        if (strpos($attachment->mime, 'image/') !== 0) {
            return;
        }

        if (strtolower($attachment->extension) === 'webp') {
            return;
        }

        $ext = strtolower($attachment->extension);

        if (! in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            return;
        }

        $diskName = config('platform.attachment.disk', 'public');
        $disk     = Storage::disk($diskName);

        $sourceRelative = $attachment->path . $attachment->name . '.' . $attachment->extension;

        if (!$disk->exists($sourceRelative)) {
            return;
        }

        $absolutePath = $disk->path($sourceRelative);
        $image        = $this->imageManager->read($absolutePath);

        $encoded     = $image->toWebp(80);
        $binary      = (string) $encoded;
        $webpName    = $attachment->name . '.webp';
        $webpRelative = $attachment->path . $webpName;

        $disk->put($webpRelative, $binary);

        $disk->delete($sourceRelative);

        $newSize = $disk->size($webpRelative);

        $attachment->forceFill([
            'extension' => 'webp',
            'mime'      => 'image/webp',
            'size'      => $newSize,
        ])->saveQuietly();
    }

    /**
     * Загружает файл с диска как Attachment и привязывает его к модели через attachment_id.
     *
     * @param  Model  $model            Модель, у которой есть поле attachment_id
     * @param  string $absolutePath     Абсолютный путь к файлу (например, database_path(...))
     * @param  string $originalName     Имя файла (для отображения)
     * @return Attachment|null
     */
    public function attachImageFromPath(Model $model, string $absolutePath, string $originalName): ?Attachment
    {
        if (!file_exists($absolutePath)) {
            return null;
        }
        $existing = $this->findExistingAttachment($originalName);

        if ($existing) {
            return $existing;
        }

        $uploaded = new UploadedFile(
            $absolutePath,
            $originalName,
            mime_content_type($absolutePath),
            null,
            false
        );

        $file       = new OrchidFile($uploaded);
        $attachment = $file->load();

        $model->attachment_id = $attachment->id;
        $model->save();

        return $attachment;
    }

    /**
     * Загружает изображение из UploadedFile в Orchid Attachment.
     * Всё, что не svg — оптимизируется в webp.
     */
    public function uploadImage(UploadedFile $file): Attachment
    {
        $orchidFile = new OrchidFile($file);
        $attachment = $orchidFile->load();

        if (strtolower($attachment->extension) !== 'svg') {
            $this->optimizeAttachment($attachment);
        }

        return $attachment;
    }

    private function findExistingAttachment(string $originalName): ?Attachment
    {
        return Attachment::query()
            ->where('original_name', $originalName)
            ->first();
    }
}
