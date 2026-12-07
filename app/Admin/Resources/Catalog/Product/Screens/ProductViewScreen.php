<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Product\Screens;

use App\Admin\Resources\Catalog\Product\Layouts\ProductMetaTableLayout;
use App\Admin\Resources\Catalog\Product\Layouts\ProductPricesTableLayout;
use App\Admin\Resources\Catalog\Product\Legends\ProductCommercialLegendLayout;
use App\Admin\Resources\Catalog\Product\Legends\ProductDimensionsLegendLayout;
use App\Admin\Resources\Catalog\Product\Legends\ProductMainLegendLayout;
use App\Admin\Resources\Catalog\ProductMedia\Layouts\ProductMediaTableLayout;
use App\Domain\Catalog\Models\Product;
use App\Domain\Region\Models\Region;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Link;
use Orchid\Support\Facades\Layout;

final class ProductViewScreen extends Screen
{
    public ?Product $product = null;
    public array $priceTargets = [];

    public function permission(): iterable
    {
        return ['platform.catalog.categories.view'];
    }

    public function query(Product $product): array
    {
        $product->load([
            'brand',
            'material',
            'media.attachment',
            'meta' => fn ($q) => $q->sorted(),
            'prices.unit',
            'prices.priceList',
            'dimensions.lengthUnit',
            'dimensions.widthUnit',
            'dimensions.depthUnit',
        ]);

        $this->product = $product;

        $regions = Region::query()
            ->whereNotNull('current_price_list_id')
            ->get()
            ->keyBy('current_price_list_id');

        $grouped = $product->prices
            ->groupBy(function ($price) use ($regions) {

                $region = $regions->get($price->price_list_id);

                return $region?->id;
            });

        $data = [
            'product' => $product,
            'meta'    => $product->meta,
        ];

        foreach ($grouped as $regionId => $prices) {
            if (!$regionId) {
                continue;
            }

            $region = $regions->get($prices->first()->price_list_id);

            if (!$region) {
                continue;
            }

            $target = 'prices_region_' . $regionId;

            $data[$target] = $prices->values();

            $this->priceTargets[$target] = $region->name;
        }

        return $data;
    }

    public function name(): ?string
    {
        return __('platform.catalog.products.screens.view.title', [
            'name' => $this->product->h1,
        ]);
    }

    public function commandBar(): iterable
    {
        $subcategory = request()->route('subcategory');

        return [
            Link::make(__('platform.common.back'))
                ->route('platform.catalog.products', $subcategory)
                ->icon('bs.arrow-left'),
             Link::make(__('platform.common.edit'))
                ->route('platform.catalog.products.edit', [
                    'subcategory' => request()->route('subcategory'),
                    'product' => $this->product,
                ])
                ->icon('bs.pencil'),
        ];
    }

    public function layout(): iterable
    {
        $layouts = [];

        foreach ($this->priceTargets as $target => $regionName) {
            $layouts[] = new ProductPricesTableLayout(
                $target,
                $regionName
            );
        }

        return [
            Layout::columns([
                new ProductMainLegendLayout(),
                new ProductCommercialLegendLayout(),
            ]),

            new ProductDimensionsLegendLayout(),

            ...$layouts,

            new ProductMetaTableLayout(),
            new ProductMediaTableLayout(),
        ];
    }
}
