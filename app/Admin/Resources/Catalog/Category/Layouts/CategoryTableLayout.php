<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Category\Layouts;

use App\Domain\Catalog\Models\Category;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;

final class CategoryTableLayout extends Table
{
    protected $target = 'categories';

    protected function columns(): iterable
    {
        return [
            TD::make('id', 'ID')
                ->sort()
                ->filter(TD::FILTER_TEXT),
            TD::make('h1', __('platform.catalog.categories.fields.h1'))
                ->filter(TD::FILTER_TEXT),
            TD::make('slug', 'Slug')
                ->filter(TD::FILTER_TEXT),
            TD::make('sort_order', __('platform.catalog.categories.fields.sort_order'))
                ->sort(),
            TD::make('is_active', __('platform.catalog.categories.fields.is_active'))
                ->render(fn (Category $category) =>
                    $category->is_active
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                )
                ->sort(),
            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Category $category) => DropDown::make()
                    ->icon('bs.three-dots-vertical')
                    ->list([
                        Link::make(__('platform.common.edit'))
                            ->route('platform.catalog.categories.edit', $category)
                            ->icon('bs.pencil'),
                        Button::make($category->is_active ? __('platform.common.deactivate') : __('platform.common.activate'))
                            ->icon('bs.power')
                            ->method('toggle')
                            ->parameters(['id' => $category->id]),
                        Link::make(__('platform.catalog.subcategories.screens.list.title'))
                            ->icon('bs.list')
                            ->route('platform.catalog.subcategories', $category)
                    ])
                ),
        ];
    }
}
