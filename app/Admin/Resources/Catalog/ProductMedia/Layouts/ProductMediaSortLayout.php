<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\ProductMedia\Layouts;

use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;

/**
 * Модалка изменения порядка медиа.
 */
final class ProductMediaSortLayout extends Rows
{
    public function fields(): array
    {
        return [
            Input::make('id')
                ->type('hidden'),
            Input::make('sort_order')
                ->type('number')
                ->min(0)
                ->required()
                ->title(__('platform.catalog.product_media.fields.sort_order'))
                ->help(__('platform.catalog.product_media.hints.sort_order')),
        ];
    }
}
