<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Product\Layouts;

use App\Domain\Catalog\Models\Brand;
use App\Domain\Catalog\Models\Material;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\Unit;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;

final class ProductEditLayout extends Rows
{
    protected function fields(): array
    {
        return [
            Input::make('product.id')->type('hidden'),
            Input::make('product.subcategory_id')->type('hidden'),

            Input::make('product.h1')
                ->title(__('platform.catalog.products.fields.h1'))
                ->placeholder(__('platform.catalog.products.placeholders.h1'))
                ->help(__('platform.catalog.products.hints.h1'))
                ->required(),

            Input::make('product.slug')
                ->title(__('platform.catalog.products.fields.slug'))
                ->placeholder(__('platform.catalog.products.placeholders.slug'))
                ->help(__('platform.catalog.products.hints.slug')),

            Input::make('product.sku')
                ->title(__('platform.catalog.products.fields.sku'))
                ->placeholder(__('platform.catalog.products.placeholders.sku'))
                ->help(__('platform.catalog.products.hints.sku'))
                ->required(),

            Relation::make('product.brand_id')
                ->fromModel(Brand::class, 'title')
                ->applyScope('active')
                ->chunk(200)
                ->title(__('platform.catalog.products.fields.brand'))
                ->help(__('platform.catalog.products.hints.brand'))
                ->empty(__('platform.common.not_selected')),

            Relation::make('product.material_id')
                ->fromModel(Material::class, 'title')
                ->applyScope('active')
                ->chunk(200)
                ->title(__('platform.catalog.products.fields.material'))
                ->help(__('platform.catalog.products.hints.material'))
                ->empty(__('platform.common.not_selected')),

            Input::make('product.seo_title')
                ->title(__('platform.catalog.products.fields.seo_title'))
                ->placeholder(__('platform.catalog.products.placeholders.seo_title'))
                ->help(__('platform.catalog.products.hints.seo_title')),

            TextArea::make('product.seo_description')
                ->title(__('platform.catalog.products.fields.seo_description'))
                ->rows(10)
                ->placeholder(__('platform.catalog.products.placeholders.seo_description'))
                ->help(__('platform.catalog.products.hints.seo_description')),

            TextArea::make('product.description')
                ->title(__('platform.catalog.products.fields.description'))
                ->rows(10)
                ->placeholder(__('platform.catalog.products.placeholders.description'))
                ->help(__('platform.catalog.products.hints.description')),

            Input::make('product.sort_order')
                ->type('number')
                ->min(0)
                ->title(__('platform.common.sort'))
                ->placeholder(__('platform.catalog.products.placeholders.sort_order'))
                ->help(__('platform.catalog.products.hints.sort_order')),

            Input::make('product.sale_percent')
                ->type('number')
                ->min(0)
                ->max(100)
                ->title(__('platform.catalog.products.fields.sale_percent'))
                ->placeholder(__('platform.catalog.products.placeholders.sale_percent'))
                ->help(__('platform.catalog.products.hints.sale_percent')),

            Switcher::make('product.is_active')
                ->title(__('platform.common.active'))
                ->help(__('platform.catalog.products.hints.is_active'))
                ->sendTrueOrFalse(),

            Switcher::make('product.in_stock')
                ->title(__('platform.catalog.products.fields.in_stock'))
                ->help(__('platform.catalog.products.hints.in_stock'))
                ->sendTrueOrFalse(),

            Group::make([
                Input::make('product.dimensions.length_from')
                    ->type('number')
                    ->step('0.001')
                    ->min(0)
                    ->title(__('platform.catalog.products.fields.length_from'))
                    ->placeholder(__('platform.catalog.products.placeholders.dimension_from')),

                Input::make('product.dimensions.length_to')
                    ->type('number')
                    ->step('0.001')
                    ->min(0)
                    ->title(__('platform.catalog.products.fields.length_to'))
                    ->placeholder(__('platform.catalog.products.placeholders.dimension_to')),

                Relation::make('product.dimensions.length_unit_id')
                    ->fromModel(Unit::class, 'title')
                    ->applyScope('system')
                    ->disabled()
                    ->title(__('platform.catalog.products.fields.length_unit'))
                    ->help(__('platform.catalog.products.hints.dimension_unit')),
            ]),

            Group::make([
                Input::make('product.dimensions.width_from')
                    ->type('number')
                    ->step('0.001')
                    ->min(0)
                    ->title(__('platform.catalog.products.fields.width_from'))
                    ->placeholder(__('platform.catalog.products.placeholders.dimension_from')),

                Input::make('product.dimensions.width_to')
                    ->type('number')
                    ->step('0.001')
                    ->min(0)
                    ->title(__('platform.catalog.products.fields.width_to'))
                    ->placeholder(__('platform.catalog.products.placeholders.dimension_to')),

                Relation::make('product.dimensions.width_unit_id')
                    ->fromModel(Unit::class, 'title')
                    ->applyScope('system')
                    ->disabled()
                    ->title(__('platform.catalog.products.fields.width_unit'))
                    ->help(__('platform.catalog.products.hints.dimension_unit')),
            ]),

            Group::make([
                Input::make('product.dimensions.depth_from')
                    ->type('number')
                    ->step('0.001')
                    ->min(0)
                    ->title(__('platform.catalog.products.fields.depth_from'))
                    ->placeholder(__('platform.catalog.products.placeholders.dimension_from')),

                Input::make('product.dimensions.depth_to')
                    ->type('number')
                    ->step('0.001')
                    ->min(0)
                    ->title(__('platform.catalog.products.fields.depth_to'))
                    ->placeholder(__('platform.catalog.products.placeholders.dimension_to')),

                Relation::make('product.dimensions.depth_unit_id')
                    ->fromModel(Unit::class, 'title')
                    ->applyScope('system')
                    ->disabled()
                    ->title(__('platform.catalog.products.fields.depth_unit'))
                    ->help(__('platform.catalog.products.hints.dimension_unit')),
            ]),

            Matrix::make('product.meta')
                ->title(__('platform.catalog.products.fields.meta'))
                ->help(__('platform.catalog.products.hints.meta'))
                ->columns([
                    __('platform.catalog.products.meta.key') => 'key',
                    __('platform.catalog.products.meta.value') => 'value',
                    __('platform.catalog.products.meta.is_full') => 'is_full',
                    __('platform.catalog.products.meta.sort_order') => 'sort_order',
                ])
                ->fields([
                    'key'        => Input::make()->required(),
                    'value'      => Input::make()->required(),
                    'is_full'    => Switcher::make()->sendTrueOrFalse(),
                    'sort_order' => Input::make()->type('number')->min(0),
                ]),

            Relation::make('product.related_ids')
                ->fromModel(Product::class, 'h1')
                ->applyScope('active')
                ->multiple()
                ->chunk(50)
                ->title(__('platform.catalog.products.fields.related_products'))
                ->help(__('platform.catalog.products.hints.related_products')),
        ];
    }
}
