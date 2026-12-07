<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Popular\Layouts;

use App\Domain\Catalog\Models\Product;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Button;

final class PopularProductsTableLayout extends Table
{
    protected $target = 'products';

    protected function columns(): iterable
    {
        return [
            TD::make('id', __('platform.catalog.products.fields.id'))
                ->width('80px'),
            TD::make('sku', __('platform.catalog.products.fields.sku')),
            TD::make('h1', __('platform.catalog.products.fields.h1')),
            TD::make('actions', __('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Product $product) =>
                    Button::make(__('platform.common.remove'))
                        ->method('remove')
                        ->parameters(['id' => $product->id])
                        ->icon('bs.trash')
                ),
        ];
    }
}
