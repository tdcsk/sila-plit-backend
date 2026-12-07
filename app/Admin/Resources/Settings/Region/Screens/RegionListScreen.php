<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Region\Screens;

use App\Domain\Region\Models\Region;
use App\Admin\Resources\Settings\Region\Layouts\RegionTableLayout;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;

final class RegionListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.settings.regions.view'];
    }

    public function name(): ?string
    {
        return __('platform.regions.screens.list.title');
    }

    public function description(): ?string
    {
        return __('platform.regions.screens.list.description');
    }

    public function query(): array
    {
        return [
            'regions' => Region::query()
                ->filters()
                ->orderBy('sort_order')
                ->paginate(),
        ];
    }

    public function commandBar(): array
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        return [
            Link::make(__('platform.common.create'))
                ->icon('bs.plus')
                ->route('platform.settings.regions.create')
                ->canSee((bool) $admin?->hasAccess('platform.settings.regions.edit')),
        ];
    }

    public function layout(): array
    {
        return [
            RegionTableLayout::class,
        ];
    }
}
