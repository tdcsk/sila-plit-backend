<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Material\Screens;

use App\Admin\Component\Actions\Catalog\Material\CreateMaterialAction;
use App\Admin\Component\Actions\Catalog\Material\UpdateMaterialAction;
use App\Admin\Component\Requests\Catalog\Material\MaterialFormRequest;
use App\Domain\Catalog\Models\Material;
use App\Admin\Resources\Catalog\Material\Layouts\MaterialEditLayout;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Support\Facades\Toast;
use Illuminate\Http\RedirectResponse;

final class MaterialEditScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.materials.edit'];
    }

    public function query(Material $material): array
    {
        return [
            'id' => $material->id,
            'material' => [
                'id' => $material->id,
                'title' => $material->title,
                'slug' => $material->slug,
                'sort_order' => $material->sort_order,
                'is_active' => $material->is_active,
            ],
        ];
    }

    public function name(): ?string
    {
        $material = request()->route('material') ?? new Material();
        return $material->exists
            ? __('platform.catalog.materials.screens.edit.title')
            : __('platform.catalog.materials.screens.create.title');
    }

    public function commandBar(): array
    {
        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.catalog.materials'),
            Button::make(__('platform.common.save'))
                ->icon('bs.check-circle')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            MaterialEditLayout::class,
        ];
    }

    public function save(
        MaterialFormRequest $request,
        CreateMaterialAction $create,
        UpdateMaterialAction $update
    ): RedirectResponse {

        $data = $request->validated();
        $materialId = (int) data_get($data, 'material.id', 0);

        if ($materialId > 0) {
            $material = Material::findOrFail($materialId);
            $update->run($material, $data);
        } else {
            $create->run($data);
        }

        Toast::success(
            __('platform.catalog.materials.toasts.saved')
        );

        return redirect()
            ->route('platform.catalog.materials');
    }
}
