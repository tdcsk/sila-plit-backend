<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Popular\Screens;

use App\Admin\Component\Actions\Catalog\Popular\AddPopularProductAction;
use App\Admin\Component\Actions\Catalog\Popular\RemovePopularProductAction;
use App\Admin\Component\Requests\Catalog\Popular\AddPopularProductRequest;
use App\Admin\Resources\Catalog\Popular\Layouts\PopularProductsAddLayout;
use App\Admin\Resources\Catalog\Popular\Layouts\PopularProductsTableLayout;
use App\Domain\Catalog\Enums\ProductTagEnum;
use App\Domain\Catalog\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Orchid\Screen\Actions\ModalToggle;

final class PopularProductsScreen extends Screen
{
    public function permission(): iterable
    {
        return [
            'platform.catalog.popular.view',
            'platform.catalog.popular.edit',
        ];
    }

    public function query(): array
    {
        $tag = Tag::query()
            ->where('slug', ProductTagEnum::POPULAR->value)
            ->first();

        return [
            'products' => $tag
                ? $tag->products()->get()
                : collect(),
        ];
    }

    public function name(): ?string
    {
        return __('platform.catalog.popular.title');
    }

    public function commandBar(): iterable
    {
        $count = Tag::where('slug', ProductTagEnum::POPULAR->value)
            ->first()
            ?->products()
            ->count() ?? 0;

        return [
            ModalToggle::make(__('platform.catalog.popular.actions.add'))
                ->modal('addProductModal')
                ->method('addProduct')
                ->icon('bs.plus-circle')
                ->canSee($count < 15),
        ];
    }

    public function layout(): iterable
    {
        return [
            PopularProductsTableLayout::class,

            Layout::modal('addProductModal', [
                PopularProductsAddLayout::class,
            ])
                ->title(__('platform.catalog.popular.modals.add.title'))
                ->applyButton(__('platform.common.add')),
        ];
    }

    public function addProduct(
        AddPopularProductRequest $request,
        AddPopularProductAction $action
    ): void {
        try {
            $action->execute(
                $request->input('product_ids')
            );

            Toast::success(
                __('platform.catalog.popular.toasts.added')
            );
        } catch (\Throwable $e) {
            Toast::error($e->getMessage());
        }
    }

    public function remove(int $id, RemovePopularProductAction $action): void
    {
        $action->execute($id);

        Toast::success(
            __('platform.catalog.popular.toasts.removed')
        );
    }
}
