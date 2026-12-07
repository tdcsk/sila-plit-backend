<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\ProductMedia\Layouts;

use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Upload;

/**
 * Модалка загрузки медиа.
 */
final class ProductMediaCreateLayout extends Rows
{
    public function fields(): array
    {
        return [
            Upload::make('attachment_id')
                ->title(__('platform.catalog.product_media.fields.file'))
                ->help(__('platform.catalog.product_media.hints.image'))
                ->maxFiles(15)
                ->maxSizes(8)
                ->acceptedFiles('image/*,video/mp4,video/webm')
                ->targetId(),
        ];
    }
}
