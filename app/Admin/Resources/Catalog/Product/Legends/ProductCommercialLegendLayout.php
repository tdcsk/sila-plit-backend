<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Product\Legends;

use App\Domain\Catalog\Models\Product;
use Orchid\Screen\Layouts\Legend;
use Orchid\Screen\Sight;

final class ProductCommercialLegendLayout extends Legend
{
    protected $target = 'product';

    protected $title = '';

    public function __construct()
    {
        $this->title = __('platform.catalog.products.blocks.commercial');
    }

    protected function columns(): iterable
    {
        return [
            Sight::make('sale_percent', __('platform.catalog.products.fields.sale_percent'))
                ->render(fn (Product $product) =>
                    $product->sale_percent
                        ? $product->sale_percent . ' %'
                        : '—'
                ),
            Sight::make('created_at', __('platform.catalog.products.fields.created_at'))
                ->render(fn (Product $product) =>
                    $product->created_at?->format('d.m.Y H:i') ?? '—'
                ),
            Sight::make('updated_at', __('platform.catalog.products.fields.updated_at'))
                ->render(fn (Product $product) =>
                    $product->updated_at?->format('d.m.Y H:i') ?? '—'
                ),
        ];
    }
}
