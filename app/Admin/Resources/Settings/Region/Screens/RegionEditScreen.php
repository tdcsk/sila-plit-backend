<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Region\Screens;

use App\Admin\Component\Actions\Settings\Region\CreateRegionAction;
use App\Admin\Component\Actions\Settings\Region\UpdateRegionAction;
use App\Admin\Component\Requests\Settings\Region\RegionFormRequest;
use App\Domain\Region\Models\Region;
use App\Admin\Resources\Settings\Region\Layouts\RegionEditLayout;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Support\Facades\Toast;

final class RegionEditScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.settings.regions.edit'];
    }

    public function query(Region $region): array
    {
        return [
            'id' => $region->id,
            'region' => [
                'id'         => $region->id,
                'slug'       => $region->slug,
                'code'       => $region->code,
                'name'       => $region->name,
                'sort_order' => $region->sort_order,
                'is_active'  => $region->is_active,
                'is_default' => $region->is_default,
                'hero_title'       => $region->hero_title,
                'hero_description' => $region->hero_description,
                'helper_title'       => $region->helper_title,
                'helper_description' => $region->helper_description,
                'legal_name'       => $region->legal_name,
                'legal_from_year'  => $region->legal_from_year,
                'legal_to_year'    => $region->legal_to_year,
                'legal_inn'      => $region->legal_inn,
                'legal_ogrn'     => $region->legal_ogrn,
                'legal_address'  => $region->legal_address,
                'helper_list'    => $region->helper_list ?? [],
                'current_price_list_id' => $region->current_price_list_id,
            ],
        ];
    }

    public function name(): ?string
    {
        $region = request()->route('region') ?? new Region();

        return $region->exists
            ? __('platform.regions.screens.edit.title')
            : __('platform.regions.screens.create.title');
    }

    public function commandBar(): array
    {
        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.settings.regions'),

            Button::make(__('platform.common.save'))
                ->icon('bs.check-circle')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            RegionEditLayout::class,
        ];
    }

    public function save(
        RegionFormRequest $request,
        CreateRegionAction $create,
        UpdateRegionAction $update
    ): RedirectResponse {

        $data = $request->validated();

        $regionId = (int) data_get($data, 'region.id', 0);

        if ($regionId > 0) {
            $region = Region::findOrFail($regionId);
            $update->run($region, $data);
        } else {
            $create->run($data);
        }

        Toast::success(__('platform.regions.toasts.saved'));

        return redirect()->route('platform.settings.regions');
    }
}
