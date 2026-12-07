<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Brand\Layouts;

use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;

final class BrandEditLayout extends Rows
{
    protected function fields(): array
    {
        return [
            Input::make('brand.id')
                ->type('hidden'),

            Input::make('brand.title')
                ->title(__('platform.catalog.brands.fields.title'))
                ->placeholder(__('platform.catalog.brands.placeholders.title'))
                ->help(__('platform.catalog.brands.hints.title'))
                ->required(),

            Input::make('brand.slug')
                ->title(__('platform.catalog.brands.fields.slug'))
                ->placeholder(__('platform.catalog.brands.placeholders.slug'))
                ->help(__('platform.catalog.brands.hints.slug')),

            Input::make('brand.sort_order')
                ->type('number')
                ->title(__('platform.catalog.brands.fields.sort_order'))
                ->placeholder(__('platform.catalog.brands.placeholders.sort_order'))
                ->help(__('platform.catalog.brands.hints.sort_order')),

            Switcher::make('brand.is_active')
                ->title(__('platform.catalog.brands.fields.is_active'))
                ->help(__('platform.catalog.brands.hints.is_active'))
                ->sendTrueOrFalse(),
        ];
    }
}
