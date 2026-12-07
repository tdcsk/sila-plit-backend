<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Brand\Layouts;

use App\Domain\Catalog\Models\Brand;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Button;

final class BrandTableLayout extends Table
{
    protected $target = 'brands';

    protected function columns(): iterable
    {
        return [
            TD::make('id', 'ID')
                ->width('120px')
                ->sort()
                ->filter(TD::FILTER_TEXT),
            TD::make('title', __('platform.catalog.brands.fields.title'))
                ->filter(TD::FILTER_TEXT),
            TD::make('slug', __('platform.catalog.brands.fields.slug'))
                ->filter(TD::FILTER_TEXT),
            TD::make('sort_order', __('platform.catalog.brands.fields.sort_order'))
                ->align(TD::ALIGN_CENTER)
                ->sort(),
            TD::make('is_active', __('platform.catalog.brands.fields.is_active'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Brand $brand) =>
                    $brand->is_active
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                )
                ->sort(),
            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Brand $brand) =>
                    DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make(__('platform.common.edit'))
                                ->route('platform.catalog.brands.edit', $brand)
                                ->icon('bs.pencil'),
                            Button::make(
                                $brand->is_active
                                    ? __('platform.common.deactivate')
                                    : __('platform.common.activate')
                            )
                                ->icon('bs.power')
                                ->method('toggle')
                                ->parameters([
                                    'id' => $brand->id,
                                ]),
                        ])
                ),
        ];
    }
}
