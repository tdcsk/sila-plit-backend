<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Product\Legends;

use App\Domain\Catalog\Models\Product;
use Orchid\Screen\Layouts\Legend;
use Orchid\Screen\Sight;

final class ProductMainLegendLayout extends Legend
{
    protected $target = 'product';

    protected $title = '';

    public function __construct()
    {
        $this->title = __('platform.catalog.products.blocks.main');
    }

    protected function columns(): iterable
    {
        return [
            Sight::make('id', __('platform.catalog.products.fields.id')),
            Sight::make('h1', __('platform.catalog.products.fields.h1')),
            Sight::make('slug', __('platform.catalog.products.fields.slug')),
            Sight::make('sku', __('platform.catalog.products.fields.sku')),
            Sight::make('brand', __('platform.catalog.products.fields.brand'))
                ->render(fn (Product $product) =>
                    $product->brand?->title ?? '—'
                ),
            Sight::make('material', __('platform.catalog.products.fields.material'))
                ->render(fn (Product $product) =>
                    $product->material?->title ?? '—'
                ),
            Sight::make('is_active', __('platform.common.active'))
                ->render(fn (Product $product) =>
                    $product->is_active
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                ),
            Sight::make('in_stock', __('platform.catalog.products.fields.in_stock'))
                ->render(fn (Product $product) =>
                    $product->in_stock
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                ),
        ];
    }
}
