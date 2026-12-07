<?php

namespace App\Listeners;

use App\Domain\Media\Services\MediaService;
use Orchid\Platform\Events\UploadFileEvent;

class OptimizeUploadedImage
{
    public function __construct(
        protected MediaService $mediaService,
    ) {}

    public function handle(UploadFileEvent $event): void
    {
        $this->mediaService->optimizeAttachment($event->attachment);
    }
}
