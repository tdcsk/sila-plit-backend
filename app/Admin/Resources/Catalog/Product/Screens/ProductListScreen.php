<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\Product\Screens;

use App\Admin\Component\Actions\Catalog\Product\ToggleProductAction;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\Subcategory;
use App\Admin\Resources\Catalog\Product\Layouts\ProductTableLayout;
use App\Domain\Catalog\Jobs\CopyProductJob;
use App\Domain\Catalog\Jobs\GenerateRelatedForSubcategoryJob;
use App\Domain\Catalog\Services\Product\ProductCacheService;
use App\Domain\Catalog\Services\Product\ProductCopyCache;
use App\Domain\Catalog\Services\Product\ProductRelatedGenerator;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Screen;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Fields\Input;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

final class ProductListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.categories.view'];
    }

    public function query(Subcategory $subcategory): array
    {
        return [
            'subcategory' => $subcategory,

            'products' => Product::query()
                ->filters()
                ->whereHas('subcategories', function ($q) use ($subcategory) {
                    $q->where('subcategories.id', $subcategory->id);
                })
                ->with('subcategories')
                ->latest()
                ->paginate(20),
        ];
    }

    public function name(): ?string
    {
        /** @var Subcategory $subcategory */
        $subcategory = request()->route('subcategory');

        return __('platform.catalog.products.screens.list.title')
            . ': ' . $subcategory->h1;
    }

    public function commandBar(): array
    {
        $subcategory = request()->route('subcategory');
        $buttons = [
            Link::make(__('platform.common.create'))
                ->icon('bs.plus')
                ->route('platform.catalog.products.create', $subcategory),

            Button::make(__('platform.catalog.products.actions.generate_related_all'))
                ->method('generateRelatedAll')
                ->icon('bs.diagram-3-fill')
                ->confirm(__('platform.catalog.products.confirms.generate_related_all')),
        ];

        if (ProductCopyCache::get($subcategory->id)) {
            $buttons[] = ModalToggle::make(__('platform.catalog.products.actions.paste'))
                ->modal('pasteProductModal')
                ->method('pasteProduct')
                ->icon('bs.clipboard-plus')
                ->modalTitle(__('platform.catalog.products.modals.paste.title'));
        }

        return $buttons;
    }

    public function layout(): array
    {
        return [
            ProductTableLayout::class,
            Layout::modal('pasteProductModal', [
                Layout::rows([
                    Input::make('copies')
                        ->title(__('platform.catalog.products.modals.paste.fields.copies'))
                        ->type('number')
                        ->value(1)
                        ->min(1)
                        ->max(100)
                        ->required(),
                ]),
            ])->applyButton(__('platform.catalog.products.modals.paste.button')),
        ];
    }

    public function copyProduct(int $id): RedirectResponse
    {
        /** @var int $subcategoryId */
        $subcategoryId = (int) request()->route('subcategory');

        ProductCopyCache::set($subcategoryId, $id);

        Toast::info(__('platform.catalog.products.toasts.make_copy'));

        return redirect()->back();
    }

    public function pasteProduct(
        Subcategory $subcategory,
        Request $request
    ): void {
        $request->validate([
            'copies' => 'required|integer|min:1|max:100',
        ]);

        $sourceProductId = ProductCopyCache::get($subcategory->id);

        if (!$sourceProductId) {
            Toast::error(__('platform.catalog.products.toasts.no_copied_product'));
            return;
        }

        CopyProductJob::dispatch(
            $subcategory->id,
            $sourceProductId,
            (int)$request->input('copies')
        );

        ProductCopyCache::forget($subcategory->id);

        Toast::info(__('platform.catalog.products.toasts.paste_job_dispatched'));
    }

    public function toggle(
        int $id,
        ToggleProductAction $toggle
    ): void {

        $product = Product::findOrFail($id);

        $toggle->run($product);

        Toast::success(
            __('platform.catalog.products.toasts.status_changed')
        );
    }

    public function generateRelated(
        int $id,
        ProductRelatedGenerator $generator,
        ProductCacheService $cache,
    ): void {
        $product = Product::findOrFail($id);

        $count = $generator->forProduct($product);
        $cache->bumpVersion();

        Toast::success(__('platform.catalog.products.toasts.related_generated', [
            'count' => $count,
        ]));
    }

    public function generateRelatedAll(Subcategory $subcategory): void
    {
        GenerateRelatedForSubcategoryJob::dispatch($subcategory->id);

        Toast::info(__('platform.catalog.products.toasts.related_generation_started'));
    }
}
