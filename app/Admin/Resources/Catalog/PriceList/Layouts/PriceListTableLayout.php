<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\PriceList\Layouts;

use App\Domain\Catalog\Enums\PriceListStatus;
use App\Domain\Catalog\Models\PriceList;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

final class PriceListTableLayout extends Table
{
    protected $target = 'price_lists';

    protected function columns(): iterable
    {
        return [
            TD::make('id', __('platform.catalog.price_lists.fields.id'))
                ->width('100px')
                ->filter(TD::FILTER_TEXT)
                ->sort(),
            TD::make('title', __('platform.catalog.price_lists.fields.title'))
                ->filter(TD::FILTER_TEXT),
            TD::make('status', __('platform.catalog.price_lists.fields.status'))
                ->render(fn (PriceList $model) =>
                    $model->status->label()
                )
                ->filter(
                    TD::FILTER_SELECT,
                    collect(PriceListStatus::cases())
                        ->mapWithKeys(fn (PriceListStatus $s) => [
                            $s->value => $s->label(),
                        ])
                        ->toArray()
                ),
            TD::make('processed_rows', __('platform.catalog.price_lists.fields.processed_rows')),
            TD::make('imported_items', __('platform.catalog.price_lists.fields.imported_items')),
            TD::make('created_at', __('platform.catalog.price_lists.fields.created_at'))
                ->sort()
                ->filter(TD::FILTER_DATE_RANGE),
            TD::make(__('platform.common.actions'))
                ->render(fn (PriceList $model) => DropDown::make()
                    ->icon('bs.three-dots-vertical')
                    ->list([
                        Link::make(__('platform.common.edit'))
                            ->route('platform.catalog.price-lists.edit', $model)
                            ->icon('bs.pencil'),
                        Button::make(__('platform.catalog.price_lists.actions.download'))
                            ->method('download')
                            ->parameters([
                                'price_list_id' => $model->id,
                            ])
                            ->icon('bs.download')
                            ->rawClick(),
                    ])
                ),
        ];
    }
}
