<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\ProductGroup\Layouts;

use App\Domain\Catalog\Models\ProductGroup;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\Button;

final class ProductGroupTableLayout extends Table
{
    protected $target = 'groups';

    protected function columns(): array
    {
        return [
            TD::make('h1', __('platform.catalog.product_groups.fields.h1'))
                ->filter(TD::FILTER_TEXT),
            TD::make('slug', __('platform.catalog.product_groups.fields.slug'))
                ->filter(TD::FILTER_TEXT),
            TD::make('sort_order', __('platform.common.sort'))
                ->align(TD::ALIGN_CENTER),
            TD::make('is_active', __('platform.common.active'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (ProductGroup $group) =>
                    $group->is_active
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                )
                ->sort(),
            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (ProductGroup $group) =>
                    DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make(__('platform.common.edit'))
                                ->route(
                                    'platform.catalog.product_groups.edit',
                                    [
                                        'subcategory' => $group->subcategory_id,
                                        'group' => $group->id,
                                    ]
                                )
                                ->icon('bs.pencil'),
                            Button::make(
                                $group->is_active
                                    ? __('platform.common.deactivate')
                                    : __('platform.common.activate')
                            )
                                ->icon('bs.power')
                                ->method('toggle')
                                ->parameters([
                                    'id' => $group->id,
                                ]),
                        ])
                ),
        ];
    }
}
