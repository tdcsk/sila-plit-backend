<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Category\Screens;

use App\Admin\Component\Actions\Catalog\Category\CreateCategoryAction;
use App\Admin\Component\Actions\Catalog\Category\UpdateCategoryAction;
use App\Admin\Component\Requests\Catalog\Category\CategoryFormRequest;
use App\Domain\Catalog\Models\Category;
use App\Admin\Resources\Catalog\Category\Layouts\CategoryEditLayout;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Support\Facades\Toast;

final class CategoryEditScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.categories.edit'];
    }

    public function query(Category $category): array
    {
        return [
            'id' => $category->id,
            'category' => [
                'id' => $category->id,
                'h1' => $category->h1,
                'slug' => $category->slug,
                'seo_title' => $category->seo_title,
                'seo_description' => $category->seo_description,
                'helper_title' => $category->helper_title,
                'helper_description' => $category->helper_description,
                'helper_list' => $category->helper_list ?? [],
                'sort_order' => $category->sort_order,
                'is_active' => $category->is_active,
                'preview' => $category->preview_attachment_id
                    ? [$category->preview_attachment_id]
                    : [],
            ],
        ];
    }

    public function name(): ?string
    {
        $category = request()->route('category') ?? new Category();

        return $category->exists
            ? __('platform.catalog.categories.screens.edit.title')
            : __('platform.catalog.categories.screens.create.title');
    }

    public function commandBar(): array
    {
        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.catalog.categories'),

            Button::make(__('platform.common.save'))
                ->icon('bs.check-circle')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            CategoryEditLayout::class,
        ];
    }

    public function save(
        CategoryFormRequest $request,
        CreateCategoryAction $create,
        UpdateCategoryAction $update
    ): RedirectResponse {
        $data = $request->validated();

        $id = (int) data_get($data, 'category.id', 0);

        if ($id > 0) {
            $category = Category::findOrFail($id);
            $update->run($category, $data);
        } else {
            $create->run($data);
        }

        Toast::success(__('platform.catalog.categories.toasts.saved'));

        return redirect()->route('platform.catalog.categories');
    }
}
