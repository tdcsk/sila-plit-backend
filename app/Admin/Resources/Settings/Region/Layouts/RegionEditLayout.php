<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Region\Layouts;

use App\Domain\Catalog\Enums\PriceListStatus;
use App\Domain\Catalog\Models\PriceList;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Layouts\Rows;

final class RegionEditLayout extends Rows
{
    protected function fields(): array
    {
        $isEdit = (bool) $this->query->get('id');

        return [
            Input::make('region.id')
                ->type('hidden'),

            Select::make('region.current_price_list_id')
                ->title(__('platform.regions.fields.price_list'))
                ->help(__('platform.regions.hints.price_list'))
                ->fromModel(
                    PriceList::class,
                    'title',
                    'id',
                    fn ($query) => $query->where('status', PriceListStatus::ACTIVE)
                )
                ->empty(),

            Input::make('region.slug')
                ->title(__('platform.regions.fields.slug'))
                ->placeholder(__('platform.regions.placeholders.slug'))
                ->help(__('platform.regions.hints.slug')),

            Input::make('region.code')
                ->title(__('platform.regions.fields.code'))
                ->placeholder(__('platform.regions.placeholders.code'))
                ->help(__('platform.regions.hints.code'))
                ->required(),

            Input::make('region.name')
                ->title(__('platform.regions.fields.name'))
                ->placeholder(__('platform.regions.placeholders.name'))
                ->help(__('platform.regions.hints.name'))
                ->required(),

            Input::make('region.sort_order')
                ->type('number')
                ->title(__('platform.regions.fields.sort_order'))
                ->placeholder(__('platform.regions.placeholders.sort_order'))
                ->help(__('platform.regions.hints.sort_order')),

            Switcher::make('region.is_active')
                ->title(__('platform.regions.fields.is_active'))
                ->help(__('platform.regions.hints.is_active')),

            Switcher::make('region.is_default')
                ->title(__('platform.regions.fields.is_default'))
                ->help(__('platform.regions.hints.is_default')),

            Input::make('region.hero_title')
                ->title(__('platform.regions.fields.hero_title'))
                ->placeholder(__('platform.regions.placeholders.hero_title'))
                ->help(__('platform.regions.hints.hero_title')),

            TextArea::make('region.hero_description')
                ->title(__('platform.regions.fields.hero_description'))
                ->placeholder(__('platform.regions.placeholders.hero_description'))
                ->help(__('platform.regions.hints.hero_description'))
                ->rows(10),

            Input::make('region.legal_name')
                ->title(__('platform.regions.fields.legal_name'))
                ->placeholder(__('platform.regions.placeholders.legal_name'))
                ->help(__('platform.regions.hints.legal_name')),

            Input::make('region.legal_inn')
                ->title(__('platform.regions.fields.legal_inn'))
                ->placeholder(__('platform.regions.placeholders.legal_inn'))
                ->help(__('platform.regions.hints.legal_inn')),

            Input::make('region.legal_ogrn')
                ->title(__('platform.regions.fields.legal_ogrn'))
                ->placeholder(__('platform.regions.placeholders.legal_ogrn'))
                ->help(__('platform.regions.hints.legal_ogrn')),

            Input::make('region.legal_address')
                ->title(__('platform.regions.fields.legal_address'))
                ->placeholder(__('platform.regions.placeholders.legal_address'))
                ->help(__('platform.regions.hints.legal_address')),

            Input::make('region.legal_from_year')
                ->type('number')
                ->title(__('platform.regions.fields.legal_from_year'))
                ->placeholder(__('platform.regions.placeholders.legal_from_year'))
                ->help(__('platform.regions.hints.legal_from_year')),

            Input::make('region.legal_to_year')
                ->type('number')
                ->title(__('platform.regions.fields.legal_to_year'))
                ->placeholder(__('platform.regions.placeholders.legal_to_year'))
                ->help(__('platform.regions.hints.legal_to_year')),

            Input::make('region.helper_title')
                ->title(__('platform.regions.fields.helper_title'))
                ->placeholder(__('platform.regions.placeholders.helper_title'))
                ->help(__('platform.regions.hints.helper_title')),

            TextArea::make('region.helper_description')
                ->title(__('platform.regions.fields.helper_description'))
                ->placeholder(__('platform.regions.placeholders.helper_description'))
                ->help(__('platform.regions.hints.helper_description'))
                ->rows(10),

            Matrix::make('region.helper_list')
                ->title(__('platform.regions.fields.helper_list'))
                ->help(__('platform.regions.hints.helper_list'))
                ->columns([
                    __('platform.regions.helper_list.title') => 'title',
                    __('platform.regions.helper_list.description') => 'description',
                ])
                ->fields([
                    'title' => Input::make()
                        ->required(),
                    'description' => TextArea::make()
                        ->rows(5),
                ]),
        ];
    }
}
