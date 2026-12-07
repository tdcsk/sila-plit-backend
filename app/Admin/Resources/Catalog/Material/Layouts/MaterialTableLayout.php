<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Material\Layouts;

use App\Domain\Catalog\Models\Material;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;

final class MaterialTableLayout extends Table
{
    protected $target = 'materials';

    protected function columns(): iterable
    {
        return [
            TD::make('id', 'ID')
                ->sort()
                ->filter(TD::FILTER_TEXT),
            TD::make('title', __('platform.catalog.materials.fields.title'))
                ->filter(TD::FILTER_TEXT),
            TD::make('slug', __('platform.catalog.materials.fields.slug'))
                ->filter(TD::FILTER_TEXT),
            TD::make('sort_order', __('platform.catalog.materials.fields.sort_order'))
                ->sort(),
            TD::make('is_active', __('platform.catalog.materials.fields.is_active'))
                ->render(fn (Material $model) =>
                    $model->is_active
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                )
                ->sort(),
            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Material $model) =>
                    DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make(__('platform.common.edit'))
                                ->route('platform.catalog.materials.edit', $model)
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
