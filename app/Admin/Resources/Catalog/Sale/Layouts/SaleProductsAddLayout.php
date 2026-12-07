<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Sale\Layouts;

use App\Domain\Catalog\Models\Product;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Relation;

final class SaleProductsAddLayout extends Rows
{
    protected function fields(): iterable
    {
        return [
            Relation::make('product_ids')
                ->title(__('platform.catalog.sale.fields.product'))
                ->fromModel(Product::class, 'h1')
                ->applyScope('notSaleTagged')
                ->chunk(200)
                ->multiple()
                ->required(),
        ];
    }
}
