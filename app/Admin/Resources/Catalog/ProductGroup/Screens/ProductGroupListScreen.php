<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\ProductGroup\Screens;

use App\Admin\Component\Actions\Catalog\ProductGroup\ToggleProductGroupAction;
use App\Domain\Catalog\Models\Subcategory;
use App\Admin\Resources\Catalog\ProductGroup\Layouts\ProductGroupTableLayout;
use App\Domain\Catalog\Models\ProductGroup;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;

final class ProductGroupListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.categories.view'];
    }

    public function query(Subcategory $subcategory): array
    {
        return [
            'subcategory' => $subcategory,
            'groups' => $subcategory
                ->productGroups()
                ->filters()
                ->paginate(),
        ];
    }

    public function name(): ?string
    {
        $subcategory = request()->route('subcategory');

        return __('platform.catalog.product_groups.screens.list.title')
            . ': ' . $subcategory->h1;
    }

    public function description(): ?string
    {
        return __('platform.catalog.product_groups.screens.list.description');
    }

    public function commandBar(): array
    {
        $subcategory = request()->route('subcategory');

        /** @var Admin */
        $admin = Auth::guard('admin')->user();

        return [
            Link::make(__('platform.common.create'))
                ->icon('bs.plus')
                ->route(
                    'platform.catalog.product_groups.create',
                    $subcategory
                )
                ->canSee((bool) $admin?->hasAccess('platform.catalog.categories.edit')),
        ];
    }

    public function layout(): array
    {
        return [
            ProductGroupTableLayout::class,
        ];
    }

    public function toggle(
        ToggleProductGroupAction $toggle
    ): void {
        $group = ProductGroup::findOrFail(request('id'));
        $toggle->run($group);

        Toast::info(__('platform.catalog.product_groups.toasts.toggled'));
    }
}
