<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Subcategory\Layouts;

use App\Domain\Catalog\Models\Subcategory;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

final class SubcategoryTableLayout extends Table
{
    protected $target = 'subcategories';

    protected function columns(): iterable
    {
        return [
            TD::make('id', 'ID')
                ->sort()
                ->filter(TD::FILTER_TEXT),
            TD::make('h1', __('platform.catalog.subcategories.fields.h1'))
                ->filter(TD::FILTER_TEXT),
            TD::make('category', __('platform.catalog.subcategories.fields.category'))
                ->render(fn (Subcategory $model) =>
                    $model->category?->h1 ?? '—'
                ),
            TD::make('sort_order', __('platform.catalog.subcategories.fields.sort_order'))
                ->sort(),
            TD::make('is_active', __('platform.catalog.subcategories.fields.is_active'))
                ->render(fn (Subcategory $model) =>
                    $model->is_active
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                )
                ->sort(),
            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Subcategory $model) => DropDown::make()
                    ->icon('bs.three-dots-vertical')
                    ->list([
                        Link::make(__('platform.common.edit'))
                            ->route(
                                'platform.catalog.subcategories.edit',
                                [
                                    'category' => $model->category,
                                    'subcategory' => $model,
                                ]
                            )
                            ->icon('bs.pencil'),
                        Link::make(__('platform.catalog.product_groups.screens.list.title'))
                            ->route(
                                'platform.catalog.product_groups',
                                [
                                    'subcategory' => $model,
                                ]
                            )
                            ->icon('bs.collection'),
                        Link::make(__('platform.catalog.products.screens.list.title'))
                            ->route(
                                'platform.catalog.products',
                                [
                                    'subcategory' => $model,
                                ]
                            )
                            ->icon('bs.box'),
                        Button::make($model->is_active ? __('platform.common.deactivate') : __('platform.common.activate'))
                            ->icon('bs.power')
                            ->method('toggle')
                            ->parameters(['id' => $model->id]),
                    ])
                ),
        ];
    }
}
