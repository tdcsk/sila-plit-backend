<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Unit\Layouts;

use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;

final class UnitEditLayout extends Rows
{
    protected function fields(): array
    {
        return [
            Input::make('unit.id')->type('hidden'),

            Input::make('unit.title')
                ->title(__('platform.catalog.units.fields.title'))
                ->placeholder(__('platform.catalog.units.placeholders.title'))
                ->help(__('platform.catalog.units.hints.title'))
                ->required(),

            Input::make('unit.slug')
                ->title(__('platform.catalog.units.fields.slug'))
                ->placeholder(__('platform.catalog.units.placeholders.slug'))
                ->help(__('platform.catalog.units.hints.slug')),

            Input::make('unit.sort_order')
                ->type('number')
                ->title(__('platform.catalog.units.fields.sort_order'))
                ->placeholder(__('platform.catalog.units.placeholders.sort_order'))
                ->help(__('platform.catalog.units.hints.sort_order'))
                ->min(0),

            Switcher::make('unit.is_active')
                ->title(__('platform.catalog.units.fields.is_active'))
                ->help(__('platform.catalog.units.hints.is_active'))
                ->sendTrueOrFalse(),
        ];
    }
}
