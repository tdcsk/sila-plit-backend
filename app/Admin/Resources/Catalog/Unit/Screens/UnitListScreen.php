<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Unit\Screens;

use App\Admin\Component\Actions\Catalog\Unit\ToggleUnitAction;
use App\Domain\Catalog\Models\Unit;
use App\Admin\Resources\Catalog\Unit\Layouts\UnitTableLayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;

final class UnitListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.units.view'];
    }

    public function name(): ?string
    {
        return __('platform.catalog.units.screens.list.title');
    }

    public function description(): ?string
    {
        return __('platform.catalog.units.screens.list.description');
    }

    public function query(): array
    {
        return [
            'units' => Unit::query()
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
                ->route('platform.catalog.units.create')
                ->canSee((bool) $admin?->hasAccess('platform.catalog.units.edit')),
        ];
    }

    public function layout(): array
    {
        return [
            UnitTableLayout::class,
        ];
    }

    public function toggle(
        ToggleUnitAction $toggle
    ): RedirectResponse {

        $unit = Unit::findOrFail((int) request('id'));

        $toggle->run($unit);

        Toast::info(
            __('platform.catalog.units.toasts.toggled')
        );

        return redirect()
            ->route('platform.catalog.units');
    }
}
