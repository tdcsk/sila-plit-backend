<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Brand\Screens;

use App\Admin\Component\Actions\Catalog\Brand\ToggleBrandAction;
use App\Domain\Catalog\Models\Brand;
use App\Admin\Resources\Catalog\Brand\Layouts\BrandTableLayout;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Link;
use Orchid\Support\Facades\Toast;

final class BrandListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.brands.view'];
    }

    public function name(): ?string
    {
        return __('platform.catalog.brands.screens.list.title');
    }

    public function description(): ?string
    {
        return __('platform.catalog.brands.screens.list.description');
    }

    public function query(): array
    {
        return [
            'brands' => Brand::query()
                ->filters()
                ->orderBy('sort_order')
                ->paginate(),
        ];
    }

    public function commandBar(): array
    {
        /** @var Admin */
        $admin = Auth::guard('admin')->user();

        return [
            Link::make(__('platform.common.create'))
                ->icon('bs.plus')
                ->route('platform.catalog.brands.create')
                ->canSee((bool) $admin?->hasAccess('platform.catalog.brands.edit')),
        ];
    }

    public function layout(): array
    {
        return [
            BrandTableLayout::class,
        ];
    }

    public function toggle(
        ToggleBrandAction $action
    ): void {

        $brand = Brand::findOrFail((int) request('id'));

        $action->run($brand);

        Toast::info(
            __('platform.catalog.brands.toasts.toggled')
        );
    }
}
