<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Unit\Layouts;

use App\Domain\Catalog\Models\Unit;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;

final class UnitTableLayout extends Table
{
    protected $target = 'units';

    protected function columns(): iterable
    {
        return [
            TD::make('id', 'ID')
                ->sort()
                ->filter(TD::FILTER_TEXT),
            TD::make('title', __('platform.catalog.units.fields.title'))
                ->filter(TD::FILTER_TEXT),
            TD::make('slug', __('platform.catalog.units.fields.slug'))
                ->filter(TD::FILTER_TEXT),
            TD::make('sort_order', __('platform.catalog.units.fields.sort_order'))
                ->sort(),
            TD::make('is_active', __('platform.catalog.units.fields.is_active'))
                ->render(fn (Unit $model) =>
                    $model->is_active
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                )
                ->sort(),
            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Unit $model) =>
                    DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make(__('platform.common.edit'))
                                ->route('platform.catalog.units.edit', $model)
                                ->icon('bs.pencil'),
                            Button::make(
                                    $model->is_active
                                        ? __('platform.common.deactivate')
                                        : __('platform.common.activate')
                                )
                                ->icon('bs.power')
                                ->method('toggle')
                                ->parameters(['id' => $model->id]),
                        ])
                ),
        ];
    }
}
