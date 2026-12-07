<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Product\Screens;

use App\Admin\Component\Actions\Catalog\Product\CreateProductAction;
use App\Admin\Component\Actions\Catalog\Product\UpdateProductAction;
use App\Admin\Component\Requests\Catalog\Product\ProductFormRequest;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\Subcategory;
use App\Admin\Resources\Catalog\Product\Layouts\ProductEditLayout;
use App\Domain\Catalog\Models\ProductRelated;
use App\Domain\Catalog\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;

final class ProductEditScreen extends Screen
{
    public function name(): ?string
    {
        $product = request()->route('product');

        return $product?->exists
            ? __('platform.catalog.products.screens.edit.title')
            : __('platform.catalog.products.screens.create.title');
    }

    public function permission(): iterable
    {
        return ['platform.catalog.categories.edit'];
    }

    public function query(
        Subcategory $subcategory,
        Product $product
    ): array {
        $dimensions = $product->exists ? $product->dimensions : null;

        $systemUnitId = Unit::system()?->id;

        return [
            'subcategory' => $subcategory,

            'product' => [
                'id' => $product->id,
                'subcategory_id' => $subcategory->id,

                'h1' => $product->h1,
                'slug' => $product->slug,
                'sku' => $product->sku,
                'seo_title' => $product->seo_title,
                'seo_description' => $product->seo_description,
                'description' => $product->description,
                'sort_order' => $product->sort_order,
                'sale_percent' => $product->sale_percent,
                'is_active' => $product->is_active,
                'in_stock' => $product->in_stock,
                'brand_id' => $product->brand_id,
                'material_id' => $product->material_id,

                'dimensions' => [
                    'length_from'    => $dimensions?->length_from,
                    'length_to'      => $dimensions?->length_to,
                    'length_unit_id' => $dimensions?->length_unit_id ?? $systemUnitId,

                    'width_from'    => $dimensions?->width_from,
                    'width_to'      => $dimensions?->width_to,
                    'width_unit_id' => $dimensions?->width_unit_id ?? $systemUnitId,

                    'depth_from'    => $dimensions?->depth_from,
                    'depth_to'      => $dimensions?->depth_to,
                    'depth_unit_id' => $dimensions?->depth_unit_id ?? $systemUnitId,
                ],

                'related_ids' => $product->exists
                    ? $product->relatedLinks()
                        ->where('source', ProductRelated::SOURCE_MANUAL)
                        ->pluck('related_product_id')
                        ->toArray()
                    : [],

                'meta' => $product->exists
                    ? $product->meta()
                        ->sorted()
                        ->get()
                        ->map(fn ($m) => [
                            'key' => $m->key,
                            'value' => $m->value,
                            'is_full' => $m->is_full,
                            'sort_order' => $m->sort_order,
                        ])->toArray()
                    : [],
            ],
        ];
    }

    public function commandBar(): array
    {
        $subcategory = request()->route('subcategory');

        return [
            Link::make(__('platform.common.back'))
                ->route('platform.catalog.products', $subcategory)
                ->icon('bs.arrow-left'),

            Button::make(__('platform.common.save'))
                ->method('save')
                ->icon('bs.check'),
        ];
    }

    public function layout(): array
    {
        return [
            ProductEditLayout::class,
        ];
    }

    public function save(
        ProductFormRequest $request,
        CreateProductAction $create,
        UpdateProductAction $update,
        Subcategory $subcategory,
        Product $product
    ): RedirectResponse {
        $data = $request->validated();

        if ($product->exists) {
            $update->run($product, $data);
        } else {
            $create->run($data);
        }

        Toast::success(__('platform.catalog.products.toasts.saved'));

        return redirect()->route(
            'platform.catalog.products',
            $subcategory
        );
    }
}
