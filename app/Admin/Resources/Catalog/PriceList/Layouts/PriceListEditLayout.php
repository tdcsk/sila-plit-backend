<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\PriceList\Layouts;

use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Rows;

final class PriceListEditLayout extends Rows
{
    protected function fields(): array
    {
        return [
            Matrix::make('rows')
                ->columns([
                    __('platform.catalog.price_lists.fields.id') => 'id',
                    __('platform.catalog.price_lists.fields.sku') => 'sku',
                    __('platform.catalog.price_lists.fields.product') => 'product',
                    __('platform.catalog.price_lists.fields.unit') => 'unit',
                    __('platform.catalog.price_lists.fields.price') => 'price',
                    __('platform.catalog.price_lists.fields.is_on_request') => 'is_on_request',
                ])
                ->fields([
                    'id' => Input::make()->readonly(),
                    'sku' => Input::make()->readonly(),
                    'product' => Input::make()->readonly(),
                    'unit' => Input::make()->readonly(),
                    'price' => Input::make()->type('number')->step('0.01'),
                    'is_on_request' => Switcher::make(),
                ]),
        ];
    }
}
