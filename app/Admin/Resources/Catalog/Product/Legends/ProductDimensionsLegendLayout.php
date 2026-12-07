<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Product\Legends;

use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\ProductDimension;
use Orchid\Screen\Layouts\Legend;
use Orchid\Screen\Sight;

final class ProductDimensionsLegendLayout extends Legend
{
    protected $target = 'product';

    protected $title = '';

    public function __construct()
    {
        $this->title = __('platform.catalog.products.blocks.dimensions');
    }

    protected function columns(): iterable
    {
        return [
            Sight::make('length', __('platform.catalog.products.fields.length'))
                ->render(fn (Product $product) => $this->formatAxis($product->dimensions, 'length')),

            Sight::make('width', __('platform.catalog.products.fields.width'))
                ->render(fn (Product $product) => $this->formatAxis($product->dimensions, 'width')),

            Sight::make('depth', __('platform.catalog.products.fields.depth'))
                ->render(fn (Product $product) => $this->formatAxis($product->dimensions, 'depth')),
        ];
    }

    private function formatAxis(?ProductDimension $dim, string $axis): string
    {
        if (!$dim) {
            return '—';
        }

        $from = $dim->{"{$axis}_from"};
        $to   = $dim->{"{$axis}_to"};
        $unit = $dim->{$axis . 'Unit'}?->title;

        if ($from === null && $to === null) {
            return '—';
        }

        $value = ($to !== null && (float) $to !== (float) $from)
            ? "{$from} – {$to}"
            : (string) $from;

        return $unit ? "{$value} {$unit}" : $value;
    }
}
