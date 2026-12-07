<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Media;

use Orchid\Attachment\Models\Attachment;

final class AttachmentService
{
    public function isVideo(Attachment $attachment): bool
    {
        return str_starts_with(
            (string) $attachment->mime,
            'video/'
        );
    }

    public function isImage(Attachment $attachment): bool
    {
        return str_starts_with(
            (string) $attachment->mime,
            'image/'
        );
    }
}
