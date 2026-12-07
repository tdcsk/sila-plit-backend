<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Subcategory\Layouts;

use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Fields\Matrix;

final class SubcategoryEditLayout extends Rows
{
    protected function fields(): array
    {
        return [
            Input::make('subcategory.id')->type('hidden'),

            Input::make('subcategory.h1')
                ->title(__('platform.catalog.subcategories.fields.h1'))
                ->placeholder(__('platform.catalog.subcategories.placeholders.h1'))
                ->help(__('platform.catalog.subcategories.hints.h1'))
                ->required(),

            Input::make('subcategory.slug')
                ->title(__('platform.catalog.subcategories.fields.slug'))
                ->placeholder(__('platform.catalog.subcategories.placeholders.slug'))
                ->help(__('platform.catalog.subcategories.hints.slug')),

            Input::make('subcategory.seo_title')
                ->title(__('platform.catalog.subcategories.fields.seo_title'))
                ->placeholder(__('platform.catalog.subcategories.placeholders.seo_title'))
                ->help(__('platform.catalog.subcategories.hints.seo_title')),

            TextArea::make('subcategory.seo_description')
                ->title(__('platform.catalog.subcategories.fields.seo_description'))
                ->placeholder(__('platform.catalog.subcategories.placeholders.seo_description'))
                ->help(__('platform.catalog.subcategories.hints.seo_description'))
                ->rows(10),

            Input::make('subcategory.helper_title')
                ->title(__('platform.catalog.subcategories.fields.helper_title'))
                ->placeholder(__('platform.catalog.subcategories.placeholders.helper_title'))
                ->help(__('platform.catalog.subcategories.hints.helper_title')),

            TextArea::make('subcategory.helper_description')
                ->title(__('platform.catalog.subcategories.fields.helper_description'))
                ->placeholder(__('platform.catalog.subcategories.placeholders.helper_description'))
                ->help(__('platform.catalog.subcategories.hints.helper_description'))
                ->rows(10),

            Matrix::make('subcategory.helper_list')
                ->title(__('platform.catalog.subcategories.fields.helper_list'))
                ->help(__('platform.catalog.subcategories.hints.helper_list'))
                ->columns([
                    __('platform.catalog.subcategories.helper_list.title') => 'title',
                    __('platform.catalog.subcategories.helper_list.description') => 'description',
                ])
                ->fields([
                    'title' => Input::make()
                        ->required(),
                    'description' => TextArea::make()
                        ->rows(5),
                ]),

            Upload::make('subcategory.preview')
                ->title(__('platform.catalog.subcategories.fields.preview'))
                ->help(__('platform.catalog.subcategories.hints.preview'))
                ->maxFiles(1)
                ->acceptedFiles('image/*')
                ->targetId()
                ->storage('public'),

            Input::make('subcategory.sort_order')
                ->type('number')
                ->title(__('platform.catalog.subcategories.fields.sort_order'))
                ->placeholder(__('platform.catalog.subcategories.placeholders.sort_order'))
                ->help(__('platform.catalog.subcategories.hints.sort_order')),

            Switcher::make('subcategory.is_active')
                ->title(__('platform.catalog.subcategories.fields.is_active'))
                ->help(__('platform.catalog.subcategories.hints.is_active'))
                ->sendTrueOrFalse(),

            Input::make('subcategory.category_id')->type('hidden'),
        ];
    }
}
