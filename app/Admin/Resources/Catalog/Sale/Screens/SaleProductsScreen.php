<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Sale\Screens;

use App\Admin\Component\Actions\Catalog\Sale\AddSaleProductAction;
use App\Admin\Component\Actions\Catalog\Sale\RemoveSaleProductAction;
use App\Admin\Component\Requests\Catalog\Sale\AddSaleProductRequest;
use App\Admin\Resources\Catalog\Sale\Layouts\SaleProductsAddLayout;
use App\Admin\Resources\Catalog\Sale\Layouts\SaleProductsTableLayout;
use App\Domain\Catalog\Enums\ProductTagEnum;
use App\Domain\Catalog\Models\Tag;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Orchid\Screen\Actions\ModalToggle;

final class SaleProductsScreen extends Screen
{
    public function permission(): iterable
    {
        return [
            'platform.catalog.sale.view',
            'platform.catalog.sale.edit',
        ];
    }

    public function query(): array
    {
        $tag = Tag::firstOrCreate(
            ['slug' => ProductTagEnum::SALE->value],
            [
                'title'     => ProductTagEnum::SALE->label(),
                'is_system' => true,
            ]
        );

        return [
            'products' => $tag->products()
                ->withDiscount()
                ->get(),
        ];
    }

    public function name(): ?string
    {
        return __('platform.catalog.sale.title');
    }

    public function commandBar(): iterable
    {
        $count = Tag::where('slug', ProductTagEnum::SALE->value)
            ->first()
            ?->products()
            ->count() ?? 0;

        return [
            ModalToggle::make(__('platform.catalog.sale.actions.add'))
                ->modal('addProductModal')
                ->method('addProduct')
                ->icon('bs.plus-circle')
                ->canSee($count < 15),
        ];
    }

    public function layout(): iterable
    {
        return [
            SaleProductsTableLayout::class,

            Layout::modal('addProductModal', [
                SaleProductsAddLayout::class,
            ])
                ->title(__('platform.catalog.sale.modals.add.title'))
                ->applyButton(__('platform.common.add')),
        ];
    }

    public function addProduct(
        AddSaleProductRequest $request,
        AddSaleProductAction $action
    ): void {
        try {
            $action->execute(
                $request->input('product_ids')
            );

            Toast::success(
                __('platform.catalog.sale.toasts.added')
            );
        } catch (\Throwable $e) {
            Toast::error($e->getMessage());
        }
    }

    public function remove(int $id, RemoveSaleProductAction $action): void
    {
        $action->execute($id);

        Toast::success(
            __('platform.catalog.sale.toasts.removed')
        );
    }
}
