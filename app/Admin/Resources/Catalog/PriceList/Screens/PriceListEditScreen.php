<?php

declare(strict_types=1);

namespace App\Admin\Resources\Catalog\PriceList\Screens;

use App\Admin\Component\Actions\Catalog\PriceList\UpdatePriceListAction;
use App\Admin\Component\Requests\Catalog\PriceList\PriceListRequest;
use App\Domain\Catalog\Models\PriceList;
use App\Admin\Resources\Catalog\PriceList\Layouts\PriceListEditLayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Orchid\Support\Facades\Toast;
use Illuminate\Http\Request;

final class PriceListEditScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.catalog.price-lists.edit'];
    }

    public function query(PriceList $priceList): array
    {
        $priceList->load([
            'items.product',
            'items.unit',
        ]);

        return [
            'priceList' => $priceList,
            'rows' => $priceList->items->map(fn ($item) => [
                'id' => $item->id,
                'sku' => $item->product->sku,
                'product' => $item->product->h1,
                'unit' => $item->unit->title,
                'price' => $item->price,
                'is_on_request' => $item->is_on_request,
            ])->toArray(),
        ];
    }

    public function name(): ?string
    {
        return __('platform.catalog.price_lists.screens.edit.title');
    }

    public function commandBar(): array
    {
        /** @var Admin */
        $admin = Auth::guard('admin')->user();

        return [
            Button::make(__('platform.common.save'))
                ->method('save')
                ->icon('bs.check-circle')
                ->canSee((bool) $admin?->hasAccess('platform.catalog.price-lists.edit')),
        ];
    }

    public function layout(): array
    {
        return [
            PriceListEditLayout::class,
        ];
    }

    public function save(
        PriceList $priceList,
        UpdatePriceListAction $action,
        PriceListRequest $request
    ): RedirectResponse {
        $action->run($priceList, $request);

        Toast::success(__('platform.catalog.price_lists.toasts.updated'));

        return back();
    }

    public function download(Request $request)
    {
        $priceList = PriceList::findOrFail(
            (int)$request->get('price_list_id')
        );

        return response()->download(
            $priceList->file_path,
            basename($priceList->file_path)
        );
    }
}
