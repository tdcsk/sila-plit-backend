<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Product\Layouts;

use App\Domain\Catalog\Models\PriceListItem;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

final class ProductPricesTableLayout extends Table
{
    protected $target;
    protected $title;

    public function __construct(string $target, string $regionName)
    {
        $this->target = $target;

        $this->title = __('platform.catalog.products.blocks.prices_for_region', [
            'region' => $regionName,
        ]);
    }

    protected function columns(): iterable
    {
        return [

            TD::make('unit', __('platform.catalog.products.fields.unit'))
                ->render(fn ($item) =>
                    $item->unit?->title ?? '—'
                ),

            TD::make('price', __('platform.catalog.products.fields.price'))
                ->render(function (PriceListItem $item) {

                    if ($item->is_on_request) {
                        return '#';
                    }

                    if ($item->price === null || (float)$item->price === 0.0) {
                        return '—';
                    }

                    return number_format((float)$item->price, 2, '.', ' ');
                }),

            TD::make('is_on_request', __('platform.catalog.products.fields.is_on_request'))
                ->align(TD::ALIGN_RIGHT)
                ->render(fn (PriceListItem $item) =>
                    $item->is_on_request
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                ),
        ];
    }
}
