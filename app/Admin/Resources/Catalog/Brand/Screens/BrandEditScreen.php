<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Brand\Screens;

use App\Admin\Component\Actions\Catalog\Brand\CreateBrandAction;
use App\Admin\Component\Actions\Catalog\Brand\UpdateBrandAction;
use App\Admin\Component\Requests\Catalog\Brand\BrandFormRequest;
use App\Domain\Catalog\Models\Brand;
use App\Admin\Resources\Catalog\Brand\Layouts\BrandEditLayout;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Support\Facades\Toast;

final class BrandEditScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.brands.edit'];
    }

    public function query(Brand $brand): array
    {
        return [
            'id' => $brand->id,
            'brand' => [
                'id'         => $brand->id,
                'title'      => $brand->title,
                'slug'       => $brand->slug,
                'sort_order' => $brand->sort_order,
                'is_active'  => $brand->is_active,
            ],
        ];
    }

    public function name(): ?string
    {
        $brand = request()->route('brand') ?? new Brand();

        return $brand->exists
            ? __('platform.catalog.brands.screens.edit.title')
            : __('platform.catalog.brands.screens.create.title');
    }

    public function commandBar(): array
    {
        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.catalog.brands'),

            Button::make(__('platform.common.save'))
                ->icon('bs.check-circle')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            BrandEditLayout::class,
        ];
    }

    public function save(
        BrandFormRequest $request,
        CreateBrandAction $create,
        UpdateBrandAction $update
    ): RedirectResponse {
        $data = $request->validated();

        $brandId = (int) data_get($data, 'brand.id', 0);

        if ($brandId > 0) {
            $brand = Brand::findOrFail($brandId);
            $update->run($brand, $data);
        } else {
            $create->run($data);
        }

        Toast::success(
            __('platform.catalog.brands.toasts.saved')
        );

        return redirect()->route('platform.catalog.brands');
    }
}
