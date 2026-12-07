<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\ProductGroup\Layouts;

use App\Domain\Catalog\Models\Product;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;

final class ProductGroupEditLayout extends Rows
{
    protected function fields(): array
    {
        $subcategory = request()->route('subcategory');

        return [
            Input::make('group.id')->type('hidden'),

            Input::make('group.h1')
                ->title(__('platform.catalog.product_groups.fields.h1'))
                ->placeholder(__('platform.catalog.product_groups.placeholders.h1'))
                ->help(__('platform.catalog.product_groups.hints.h1'))
                ->required(),

            Input::make('group.slug')
                ->title(__('platform.catalog.product_groups.fields.slug'))
                ->placeholder(__('platform.catalog.product_groups.placeholders.slug'))
                ->help(__('platform.catalog.product_groups.hints.slug')),

            Input::make('group.helper_title')
                ->title(__('platform.catalog.product_groups.fields.helper_title'))
                ->placeholder(__('platform.catalog.product_groups.placeholders.helper_title'))
                ->help(__('platform.catalog.product_groups.hints.helper_title')),

            TextArea::make('group.helper_description')
                ->title(__('platform.catalog.product_groups.fields.helper_description'))
                ->placeholder(__('platform.catalog.product_groups.placeholders.helper_description'))
                ->help(__('platform.catalog.product_groups.hints.helper_description'))
                ->rows(10),

            Matrix::make('group.helper_list')
                ->title(__('platform.catalog.product_groups.fields.helper_list'))
                ->help(__('platform.catalog.product_groups.hints.helper_list'))
                ->columns([
                    __('platform.catalog.product_groups.helper_list.title') => 'title',
                    __('platform.catalog.product_groups.helper_list.description') => 'description',
                ])
                ->fields([
                    'title' => Input::make()
                        ->required(),
                    'description' => TextArea::make()
                        ->rows(5),
                ]),

            Relation::make('group.products')
                ->fromModel(Product::class, 'h1')
                ->multiple()
                ->applyScope('bySubcategory', $subcategory->id)
                ->chunk(200)
                ->title(__('platform.catalog.product_groups.fields.products'))
                ->help(__('platform.catalog.product_groups.hints.products')),

            Input::make('group.sort_order')
                ->type('number')
                ->min(0)
                ->placeholder(__('platform.catalog.product_groups.placeholders.sort_order'))
                ->title(__('platform.common.sort'))
                ->help(__('platform.catalog.product_groups.hints.sort_order')),

            Switcher::make('group.is_active')
                ->title(__('platform.common.active'))
                ->help(__('platform.catalog.product_groups.hints.is_active'))
                ->sendTrueOrFalse(),

            Input::make('group.subcategory_id')->type('hidden'),
        ];
    }
}
