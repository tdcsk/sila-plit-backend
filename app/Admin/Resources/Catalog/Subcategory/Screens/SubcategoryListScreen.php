<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Subcategory\Screens;

use App\Admin\Component\Actions\Catalog\Subcategory\ToggleSubcategoryAction;
use App\Domain\Catalog\Models\Category;
use App\Admin\Resources\Catalog\Subcategory\Layouts\SubcategoryTableLayout;
use App\Domain\Catalog\Models\Subcategory;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;

final class SubcategoryListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.categories.view'];
    }

    public function query(Category $category): array
    {
        return [
            'category' => $category,
            'subcategories' => $category
                ->subcategories()
                ->filters()
                ->orderBy('sort_order')
                ->paginate(),
        ];
    }

    public function name(): ?string
    {
        /** @var Category $category */
        $category = request()->route('category');

        return __('platform.catalog.subcategories.screens.list.title')
            . ': ' . $category->h1;
    }

    public function description(): ?string
    {
        return __('platform.catalog.subcategories.screens.list.description');
    }

    public function commandBar(): array
    {
        /** @var Category $category */
        $category = request()->route('category');

        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        return [
            Link::make(__('platform.common.create'))
                ->icon('bs.plus')
                ->route('platform.catalog.subcategories.create', $category)
                ->canSee((bool) $admin?->hasAccess('platform.catalog.categories.edit')),
        ];
    }

    public function layout(): array
    {
        return [
            SubcategoryTableLayout::class,
        ];
    }

    public function toggle(
        int $id,
        ToggleSubcategoryAction $action
    ): void {

        $subcategory = Subcategory::findOrFail($id);

        $action->run($subcategory);

        Toast::info(
            __('platform.catalog.subcategories.toasts.toggled')
        );
    }
}
