<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Unit\Screens;

use App\Domain\Catalog\Models\Unit;
use App\Admin\Component\Requests\Catalog\Unit\UnitFormRequest;
use App\Admin\Component\Actions\Catalog\Unit\CreateUnitAction;
use App\Admin\Component\Actions\Catalog\Unit\UpdateUnitAction;
use App\Admin\Component\Actions\Catalog\Unit\ToggleUnitAction;
use App\Admin\Resources\Catalog\Unit\Layouts\UnitEditLayout;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Support\Facades\Toast;

final class UnitEditScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.units.edit'];
    }

    public function query(Unit $unit): array
    {
        return [
            'id' => $unit->id,
            'unit' => [
                'id' => $unit->id,
                'title' => $unit->title,
                'slug' => $unit->slug,
                'sort_order' => $unit->sort_order,
                'is_active' => $unit->is_active,
            ],
        ];
    }

    public function name(): ?string
    {
        $unit = request()->route('unit') ?? new Unit();

        return $unit->exists
            ? __('platform.catalog.units.screens.edit.title')
            : __('platform.catalog.units.screens.create.title');
    }

    public function commandBar(): array
    {
        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.catalog.units'),

            Button::make(__('platform.common.save'))
                ->icon('bs.check-circle')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            UnitEditLayout::class,
        ];
    }

    public function save(
        UnitFormRequest $request,
        CreateUnitAction $create,
        UpdateUnitAction $update
    ): RedirectResponse {

        $data = $request->validated();
        $unitId = (int) data_get($data, 'unit.id', 0);

        if ($unitId > 0) {
            $unit = Unit::findOrFail($unitId);
            $update->run($unit, $data);
        } else {
            $create->run($data);
        }

        Toast::success(
            __('platform.catalog.units.toasts.saved')
        );

        return redirect()
            ->route('platform.catalog.units');
    }
}
