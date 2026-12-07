<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Subcategory\Screens;

use App\Admin\Component\Actions\Catalog\Subcategory\CreateSubcategoryAction;
use App\Admin\Component\Actions\Catalog\Subcategory\UpdateSubcategoryAction;
use App\Admin\Component\Requests\Catalog\Subcategory\SubcategoryFormRequest;
use App\Domain\Catalog\Models\Category;
use App\Domain\Catalog\Models\Subcategory;
use App\Admin\Resources\Catalog\Subcategory\Layouts\SubcategoryEditLayout;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Support\Facades\Toast;

final class SubcategoryEditScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.categories.edit'];
    }

    public function query(
        Category $category,
        Subcategory $subcategory
    ): array {
        return [
            'category' => $category,
            'id' => $subcategory->id,
            'subcategory' => [
                'id' => $subcategory->id,
                'category_id' => $subcategory->category_id ?: $category->id,
                'h1' => $subcategory->h1,
                'slug' => $subcategory->slug,
                'seo_title' => $subcategory->seo_title,
                'seo_description' => $subcategory->seo_description,
                'helper_title' => $subcategory->helper_title,
                'helper_description' => $subcategory->helper_description,
                'helper_list' => $subcategory->helper_list ?? [],
                'sort_order' => $subcategory->sort_order,
                'is_active' => $subcategory->is_active,
                'preview' => $subcategory->preview_attachment_id
                    ? [$subcategory->preview_attachment_id]
                    : [],
            ],
        ];
    }

    public function name(): ?string
    {
        $subcategory = request()->route('subcategory');

        return $subcategory?->exists
            ? __('platform.catalog.subcategories.screens.edit.title')
            : __('platform.catalog.subcategories.screens.create.title');
    }

    public function commandBar(): array
    {
        /** @var Category $category */
        $category = request()->route('category')
            ?? request()->route('subcategory')?->category;

        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.catalog.subcategories', $category),

            Button::make(__('platform.common.save'))
                ->icon('bs.check-circle')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            SubcategoryEditLayout::class,
        ];
    }

    public function save(
        SubcategoryFormRequest $request,
        CreateSubcategoryAction $create,
        UpdateSubcategoryAction $update
    ): RedirectResponse {
        $data = $request->validated();

        /** @var Category $category */
        $category = Category::findOrFail((int) data_get($data, 'subcategory.category_id', 0));

        $subcategoryId = (int) data_get($data, 'subcategory.id', 0);

        if ($subcategoryId > 0) {
            $subcategory = Subcategory::findOrFail($subcategoryId);
            $update->run($subcategory, $data);
        } else {
            $subcategory = $create->run($category, $data);
        }

        Toast::success(
            __('platform.catalog.subcategories.toasts.saved')
        );

        return redirect()
            ->route('platform.catalog.subcategories', $category);
    }
}
