<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Material\Layouts;

use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;

final class MaterialEditLayout extends Rows
{
    protected function fields(): array
    {
        return [
            Input::make('material.id')->type('hidden'),
            Input::make('material.title')
                ->title(__('platform.catalog.materials.fields.title'))
                ->placeholder(__('platform.catalog.materials.placeholders.title'))
                ->help(__('platform.catalog.materials.hints.title'))
                ->required(),
            Input::make('material.slug')
                ->title(__('platform.catalog.materials.fields.slug'))
                ->placeholder(__('platform.catalog.materials.placeholders.slug'))
                ->help(__('platform.catalog.materials.hints.slug')),
            Input::make('material.sort_order')
                ->type('number')
                ->title(__('platform.catalog.materials.fields.sort_order'))
                ->placeholder(__('platform.catalog.materials.placeholders.sort_order'))
                ->help(__('platform.catalog.materials.hints.sort_order')),
            Switcher::make('material.is_active')
                ->title(__('platform.catalog.materials.fields.is_active'))
                ->help(__('platform.catalog.materials.hints.is_active'))
                ->sendTrueOrFalse(),
        ];
    }
}
