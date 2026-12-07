<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\ProductMedia\Screens;

use App\Admin\Component\Actions\Catalog\ProductMedia\CreateProductMediaAction;
use App\Admin\Component\Actions\Catalog\ProductMedia\DeleteProductMediaAction;
use App\Admin\Component\Actions\Catalog\ProductMedia\ReorderProductMediaAction;
use App\Admin\Component\Actions\Catalog\ProductMedia\SetMainProductMediaAction;
use App\Admin\Component\Actions\Catalog\ProductMedia\SetPreviewProductMediaAction;
use App\Admin\Resources\Catalog\ProductMedia\Layouts\ProductMediaCreateLayout;
use App\Admin\Resources\Catalog\ProductMedia\Layouts\ProductMediaSortLayout;
use App\Admin\Resources\Catalog\ProductMedia\Layouts\ProductMediaTableLayout;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\ProductMedia;
use App\Domain\Catalog\Models\Subcategory;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class ProductMediaScreen extends Screen
{
    public const MAX_MEDIA = 10;

    public ?Product $product = null;
    public ?Subcategory $subcategory = null;

    public function permission(): iterable
    {
        return ['platform.catalog.categories.edit'];
    }

    public function query(Subcategory $subcategory, Product $product): array
    {
        $this->product = $product;
        $this->subcategory = $subcategory;

        return [
            'product' => $product,
            'media' => $product->media()->with('attachment')->get(),
            'remaining' => max(0, self::MAX_MEDIA - $product->media()->count()),
        ];
    }

    public function name(): ?string
    {
        return __('platform.catalog.product_media.title')
            . ' — ' . $this->product->h1;
    }

    public function commandBar(): array
    {
        return [
            ModalToggle::make(__('platform.catalog.product_media.actions.add'))
                ->icon('bs.plus')
                ->modal('createMediaModal')
                ->method('create')
                ->canSee($this->product->media()->count() < self::MAX_MEDIA),
        ];
    }

    public function layout(): array
    {
        return [
            ProductMediaTableLayout::class,

            Layout::modal('editSortModal', ProductMediaSortLayout::class)
                ->title(__('platform.catalog.product_media.modals.sort.title'))
                ->deferred('loadMediaForSort')
                ->method('updateSort'),
            Layout::modal('createMediaModal', ProductMediaCreateLayout::class)
                ->title(__('platform.catalog.product_media.create.title'))
                ->method('create'),
        ];
    }

    public function loadMediaForSort(ProductMedia $media): array
    {
        return [
            'id' => $media->id,
            'sort_order' => $media->sort_order,
        ];
    }

    public function create(
        CreateProductMediaAction $action
    ): RedirectResponse {
        $action->run($this->product, request()->all());

        Toast::success(__('platform.catalog.product_media.toasts.created'));

        return back();
    }

    public function delete(
        int $media,
        DeleteProductMediaAction $action
    ): RedirectResponse {
        $action->run(ProductMedia::findOrFail($media));

        Toast::warning(__('platform.catalog.product_media.toasts.deleted'));

        return back();
    }

    public function setMain(
        int $media,
        SetMainProductMediaAction $action
    ): RedirectResponse {
        $action->run(ProductMedia::findOrFail($media));

        Toast::info(__('platform.catalog.product_media.toasts.main_set'));

        return back();
    }

    public function setPreview(
        int $media,
        SetPreviewProductMediaAction $action
    ): RedirectResponse {
        $action->run(ProductMedia::findOrFail($media));

        Toast::info(__('platform.catalog.product_media.toasts.preview_set'));

        return back();
    }

    public function reorder(
        ReorderProductMediaAction $action
    ): RedirectResponse {
        $action->run(request()->input('order', []));

        Toast::info(__('platform.catalog.product_media.toasts.reordered'));

        return back();
    }

    public function updateSort(Request $request): void
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'exists:product_media,id'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $media = ProductMedia::findOrFail($data['id']);
        $productId = $media->product_id;

        $oldOrder = $media->sort_order;
        $newOrder = $data['sort_order'];

        if ($oldOrder === $newOrder) {
            return;
        }

        DB::transaction(function () use (
            $media,
            $productId,
            $oldOrder,
            $newOrder,
        ) {
            if ($newOrder > $oldOrder) {
                ProductMedia::query()
                    ->where('product_id', $productId)
                    ->whereBetween('sort_order', [$oldOrder + 1, $newOrder])
                    ->decrement('sort_order');
            } else {
                ProductMedia::query()
                    ->where('product_id', $productId)
                    ->whereBetween('sort_order', [$newOrder, $oldOrder - 1])
                    ->increment('sort_order');
            }

            $media->update([
                'sort_order' => $newOrder,
            ]);
        });

        Toast::success(__('platform.catalog.product_media.toasts.sort_updated'));
    }
}
