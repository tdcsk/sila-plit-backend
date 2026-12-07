<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Product\Layouts;

use App\Domain\Catalog\Models\ProductMeta;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

final class ProductMetaTableLayout extends Table
{
    protected $target = 'meta';

    protected $title = '';

    public function __construct()
    {
        $this->title = __('platform.catalog.products.blocks.meta');
    }

    protected function columns(): iterable
    {
        return [
            TD::make('key', __('platform.catalog.products.fields.meta_key')),
            TD::make('value', __('platform.catalog.products.fields.meta_value')),
            TD::make('is_full', __('platform.catalog.products.fields.meta_type'))
                ->render(fn (ProductMeta $meta) =>
                    $meta->is_full
                        ? __('platform.catalog.products.meta.full')
                        : __('platform.catalog.products.meta.short')
                ),
        ];
    }
}
