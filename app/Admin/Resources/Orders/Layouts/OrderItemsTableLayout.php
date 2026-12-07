<?php

declare(strict_types=1);

namespace App\Admin\Resources\Orders\Layouts;

use App\Domain\Order\Models\OrderItem;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

final class OrderItemsTableLayout extends Table
{
    protected $target = 'items';

    protected function columns(): iterable
    {
        return [
            TD::make('image', __('platform.orders.item_fields.image'))
                ->align(TD::ALIGN_CENTER)
                ->width('80px')
                ->render(function (OrderItem $item) {
                    $product = $item->product;

                    $url = $product?->previewMedia()?->url
                        ?? $product?->mainMedia()?->url;

                    if (!$url) {
                        return '<span class="text-muted">—</span>';
                    }

                    return sprintf(
                        '<img src="%s" alt="%s" style="width:60px;height:60px;object-fit:cover;border-radius:6px;">',
                        e($url),
                        e($item->product_h1),
                    );
                }),

            TD::make('product_h1', __('platform.orders.item_fields.product_h1'))
                ->render(fn (OrderItem $item) => e($item->product_h1)),

            TD::make('product_sku', __('platform.orders.item_fields.product_sku')),

            TD::make('quantity', __('platform.orders.item_fields.quantity'))
                ->align(TD::ALIGN_RIGHT)
                ->render(fn (OrderItem $item) =>
                    $item->quantity . ($item->unit_name ? ' ' . e($item->unit_name) : '')
                ),

            TD::make('unit_price', __('platform.orders.item_fields.unit_price'))
                ->align(TD::ALIGN_RIGHT)
                ->render(fn (OrderItem $item) =>
                    $item->is_on_request
                        ? '<em>' . __('platform.orders.on_request') . '</em>'
                        : number_format((float) $item->unit_price, 2, '.', ' ') . ' ₽'
                ),

            TD::make('subtotal', __('platform.orders.item_fields.subtotal'))
                ->align(TD::ALIGN_RIGHT)
                ->render(fn (OrderItem $item) =>
                    $item->is_on_request
                        ? '—'
                        : '<strong>' .
                            number_format((float) $item->subtotal, 2, '.', ' ') .
                            ' ₽</strong>'
                ),
        ];
    }
}
