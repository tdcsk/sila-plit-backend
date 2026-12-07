<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\ProductGroup\Screens;

use App\Admin\Component\Actions\Catalog\ProductGroup\CreateProductGroupAction;
use App\Admin\Component\Actions\Catalog\ProductGroup\UpdateProductGroupAction;
use App\Admin\Component\Requests\Catalog\ProductGroup\ProductGroupFormRequest;
use App\Domain\Catalog\Models\ProductGroup;
use App\Domain\Catalog\Models\Subcategory;
use App\Admin\Resources\Catalog\ProductGroup\Layouts\ProductGroupEditLayout;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;

final class ProductGroupEditScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.categories.edit'];
    }

    public function query(
        Subcategory $subcategory,
        ?ProductGroup $group = null
    ): array {
        $group = $group ?? new ProductGroup();

        return [
            'subcategory' => $subcategory,
            'group' => [
                'id' => $group->id,
                'subcategory_id' => $subcategory->id,
                'h1' => $group->h1,
                'slug' => $group->slug,
                'helper_title' => $group->helper_title,
                'helper_description' => $group->helper_description,
                'helper_list' => $group->helper_list ?? [],
                'sort_order' => $group->sort_order,
                'is_active' => $group->is_active,
                'products' => $group->exists
                    ? $group->products()->pluck('products.id')->toArray()
                    : [],
            ],
        ];
    }

    public function name(): ?string
    {
        $group = request()->route('group');

        return $group?->exists
            ? __('platform.catalog.product_groups.screens.edit.title')
            : __('platform.catalog.product_groups.screens.create.title');
    }

    public function commandBar(): array
    {
        $subcategory = request()->route('subcategory');

        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route(
                    'platform.catalog.product_groups',
                    $subcategory
                ),

            Button::make(__('platform.common.save'))
                ->icon('bs.check-circle')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            ProductGroupEditLayout::class,
        ];
    }

    public function save(
        ProductGroupFormRequest $request,
        CreateProductGroupAction $create,
        UpdateProductGroupAction $update
    ): RedirectResponse {

        $data = $request->validated();
        $subcategory = Subcategory::findOrFail((int) data_get($data, 'group.subcategory_id', 0));
        $groupId = (int) data_get($data, 'group.id', 0);

        if ($groupId > 0) {
            $group = ProductGroup::findOrFail($groupId);
            $update->run($group, $data);
        } else {
            $create->run($subcategory, $data);
        }

        Toast::success(__('platform.catalog.product_groups.toasts.saved'));

        return redirect()->route(
            'platform.catalog.product_groups',
            $subcategory
        );
    }
}
