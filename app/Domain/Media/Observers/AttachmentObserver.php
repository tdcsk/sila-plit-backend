<?php

namespace App\Domain\Media\Observers;

use Orchid\Attachment\Models\Attachment;
use App\Domain\Media\Services\MediaService;

class AttachmentObserver
{
    public function __construct(
        protected MediaService $mediaService,
    ) {}

    public function created(Attachment $attachment): void
    {
        $this->mediaService->optimizeAttachment($attachment);
    }
}
