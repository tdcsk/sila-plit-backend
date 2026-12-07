<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Product\Layouts;

use App\Domain\Catalog\Models\ProductMedia;
use Illuminate\Support\HtmlString;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

final class ProductMediaTableLayout extends Table
{
    protected $target = 'product.media';

    protected $title = '';

    public function __construct()
    {
        $this->title = __('platform.catalog.products.blocks.media');
    }

    protected function columns(): iterable
    {
        return [
            TD::make('image', __('platform.catalog.products.fields.image'))
                ->render(fn (ProductMedia $media) =>
                    $media->url
                        ? new HtmlString(
                            '<img src="'.e($media->url).'" style="max-width:100px;border-radius:6px;">'
                        )
                        : '—'
                ),
            TD::make('type', __('platform.catalog.products.fields.media_type')),
            TD::make('is_main', __('platform.catalog.products.fields.is_main'))
                ->render(fn (ProductMedia $media) =>
                    $media->is_main
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                ),
        ];
    }
}
