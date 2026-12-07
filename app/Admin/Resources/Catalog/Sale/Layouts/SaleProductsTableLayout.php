<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Sale\Layouts;

use App\Domain\Catalog\Models\Product;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Button;

final class SaleProductsTableLayout extends Table
{
    protected $target = 'products';

    protected function columns(): iterable
    {
        return [
            TD::make('id', __('platform.catalog.products.fields.id'))
                ->width('80px'),
            TD::make('sku', __('platform.catalog.products.fields.sku')),
            TD::make('h1', __('platform.catalog.products.fields.h1')),
            TD::make('sale_percent', __('platform.catalog.products.fields.sale_percent'))
                ->render(fn (Product $product) =>
                    $product->sale_percent . '%'
                ),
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
