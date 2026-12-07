<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Product\Layouts;

use App\Domain\Catalog\Models\Product;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;

final class ProductTableLayout extends Table
{
    protected $target = 'products';

    protected function columns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('120px')
                ->sort()
                ->filter(TD::FILTER_TEXT),
            TD::make('h1', __('platform.catalog.products.fields.h1'))
                ->filter(TD::FILTER_TEXT),
            TD::make('is_active', __('platform.common.active'))
                ->render(fn(Product $model) =>
                    $model->is_active
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                )
                ->sort(),
            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Product $model) =>
                    DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([
                            Link::make(__('platform.common.edit'))
                                ->route('platform.catalog.products.edit', [
                                    'subcategory' => request()->route('subcategory'),
                                    'product' => $model,
                                ])
                                ->icon('bs.pencil'),
                            Link::make(__('platform.common.view'))
                                ->route('platform.catalog.products.view', [
                                    'subcategory' => request()->route('subcategory'),
                                    'product' => $model,
                                ])
                                ->icon('bs.eye'),
                            Link::make(__('platform.catalog.products.actions.media'))
                                ->icon('bs.images')
                                ->route('platform.catalog.products.media', [
                                    'subcategory' => request()->route('subcategory'),
                                    'product' => $model,
                                ]),
                            Button::make(__('platform.catalog.products.actions.copy'))
                                ->method('copyProduct')
                                ->parameters(['id' => $model->id])
                                ->icon('bs.copy'),
                            Button::make(__('platform.catalog.products.actions.generate_related'))
                                ->method('generateRelated')
                                ->parameters(['id' => $model->id])
                                ->icon('bs.diagram-3')
                                ->confirm(__('platform.catalog.products.confirms.generate_related')),
                            Button::make($model->is_active
                                    ? __('platform.common.deactivate')
                                    : __('platform.common.activate')
                                )
                                ->method('toggle')
                                ->parameters(['id' => $model->id])
                                ->icon('bs.power'),
                        ])
                ),
        ];
    }
}
