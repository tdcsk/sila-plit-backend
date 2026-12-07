<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Category\Layouts;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Rows;

final class CategoryEditLayout extends Rows
{
    protected function fields(): array
    {
        return [
            Input::make('category.id')
                ->type('hidden'),
            Input::make('category.h1')
                ->title(__('platform.catalog.categories.fields.h1'))
                ->placeholder(__('platform.catalog.categories.placeholders.h1'))
                ->help(__('platform.catalog.categories.hints.h1'))
                ->required(),
            Input::make('category.slug')
                ->title(__('platform.catalog.categories.fields.slug'))
                ->placeholder(__('platform.catalog.categories.placeholders.slug'))
                ->help(__('platform.catalog.categories.hints.slug')),
            Input::make('category.seo_title')
                ->title(__('platform.catalog.categories.fields.seo_title'))
                ->placeholder(__('platform.catalog.categories.placeholders.seo_title'))
                ->help(__('platform.catalog.categories.hints.seo_title')),
            TextArea::make('category.seo_description')
                ->title(__('platform.catalog.categories.fields.seo_description'))
                ->placeholder(__('platform.catalog.categories.placeholders.seo_description'))
                ->help(__('platform.catalog.categories.hints.seo_description'))
                ->rows(10),
            Input::make('category.helper_title')
                ->title(__('platform.catalog.categories.fields.helper_title'))
                ->placeholder(__('platform.catalog.categories.placeholders.helper_title'))
                ->help(__('platform.catalog.categories.hints.helper_title')),
            TextArea::make('category.helper_description')
                ->title(__('platform.catalog.categories.fields.helper_description'))
                ->placeholder(__('platform.catalog.categories.placeholders.helper_description'))
                ->help(__('platform.catalog.categories.hints.helper_description'))
                ->rows(10),
            Matrix::make('category.helper_list')
                ->title(__('platform.catalog.categories.fields.helper_list'))
                ->help(__('platform.catalog.categories.hints.helper_list'))
                ->columns([
                    __('platform.catalog.categories.helper_list.title') => 'title',
                    __('platform.catalog.categories.helper_list.description') => 'description',
                ])
                ->fields([
                    'title' => Input::make()
                        ->required(),
                    'description' => TextArea::make()
                        ->rows(5),
                ]),
            Upload::make('category.preview')
                ->title(__('platform.catalog.categories.fields.preview'))
                ->help(__('platform.catalog.categories.hints.preview'))
                ->maxFiles(1)
                ->maxFileSize(8)
                ->targetId()
                ->acceptedFiles('image/*')
                ->storage('public'),
            Input::make('category.sort_order')
                ->type('number')
                ->title(__('platform.catalog.categories.fields.sort_order'))
                ->placeholder(__('platform.catalog.categories.placeholders.sort_order'))
                ->help(__('platform.catalog.categories.hints.sort_order')),
            Switcher::make('category.is_active')
                ->title(__('platform.catalog.categories.fields.is_active'))
                ->help(__('platform.catalog.categories.hints.is_active')),
        ];
    }
}
