<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Popular\Layouts;

use App\Domain\Catalog\Models\Product;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Relation;

final class PopularProductsAddLayout extends Rows
{
    protected function fields(): iterable
    {
        return [
            Relation::make('product_ids')
                ->title(__('platform.catalog.popular.fields.product'))
                ->fromModel(Product::class, 'h1')
                ->applyScope('notPopular')
                ->chunk(200)
                ->multiple()
                ->required(),
        ];
    }
}
