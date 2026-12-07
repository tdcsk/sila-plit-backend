<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Category\Screens;

use App\Admin\Component\Actions\Catalog\Category\ToggleCategoryAction;
use App\Domain\Catalog\Models\Category;
use App\Admin\Resources\Catalog\Category\Layouts\CategoryTableLayout;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Link;
use Orchid\Support\Facades\Toast;

final class CategoryListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.categories.view'];
    }

    public function name(): ?string
    {
        return __('platform.catalog.categories.screens.list.title');
    }

    public function description(): ?string
    {
        return __('platform.catalog.categories.screens.list.description');
    }

    public function query(): array
    {
        return [
            'categories' => Category::query()
                ->filters()
                ->sorted()
                ->paginate(),
        ];
    }

    public function commandBar(): array
    {
        return [
            Link::make(__('platform.common.create'))
                ->icon('bs.plus')
                ->route('platform.catalog.categories.create'),
        ];
    }

    public function layout(): array
    {
        return [
            CategoryTableLayout::class,
        ];
    }

    public function toggle(
        int $id,
        ToggleCategoryAction $toggle
    ): void {

        $category = Category::findOrFail($id);

        $toggle->run($category);

        Toast::info(__('platform.catalog.categories.toasts.toggled'));
    }
}
