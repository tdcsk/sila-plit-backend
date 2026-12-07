<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Material\Screens;

use App\Admin\Component\Actions\Catalog\Material\ToggleMaterialAction;
use App\Domain\Catalog\Models\Material;
use App\Admin\Resources\Catalog\Material\Layouts\MaterialTableLayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;

final class MaterialListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.materials.view'];
    }

    public function name(): ?string
    {
        return __('platform.catalog.materials.screens.list.title');
    }

    public function description(): ?string
    {
        return __('platform.catalog.materials.screens.list.description');
    }

    public function query(): array
    {
        return [
            'materials' => Material::query()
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
                ->route('platform.catalog.materials.create')
                ->canSee((bool) $admin?->hasAccess('platform.catalog.materials.edit')),
        ];
    }

    public function layout(): array
    {
        return [
            MaterialTableLayout::class,
        ];
    }

    public function toggle(
        ToggleMaterialAction $toggle
    ): RedirectResponse {

        $material = Material::findOrFail((int) request('id'));

        $toggle->run($material);

        Toast::info(
            __('platform.catalog.materials.toasts.toggled')
        );

        return redirect()
            ->route('platform.catalog.materials');
    }
}
