<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Region\Layouts;

use App\Domain\Region\Models\Region;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

final class RegionTableLayout extends Table
{
    protected $target = 'regions';

    protected function columns(): iterable
    {
        return [
            TD::make('id', 'ID'),
            TD::make('code', __('platform.regions.fields.code')),
            TD::make('name', __('platform.regions.fields.name')),
            TD::make('current_price_list_id', __('platform.regions.fields.price_list'))
                ->render(fn (Region $region) =>
                    $region->currentPriceList?->title ?? '-'
                ),
            TD::make('sort_order', __('platform.regions.fields.sort_order')),

            TD::make('is_active', __('platform.regions.fields.is_active'))
                ->render(fn (Region $region) =>
                    $region->is_active ? __('platform.common.yes')
                        : __('platform.common.no')
                ),
            TD::make('is_default', __('platform.regions.fields.is_default'))
                ->render(fn (Region $region) =>
                    $region->is_default ? __('platform.common.yes')
                        : __('platform.common.no')
                ),
            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Region $region) =>
                    Link::make(__('platform.common.edit'))
                        ->route('platform.settings.regions.edit', $region)
                        ->icon('bs.pencil')
                ),

        ];
    }
}
