<?php

declare(strict_types=1);

namespace App\Admin\Resources\Orders\Layouts;

use App\Domain\Order\Models\Order;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

final class OrderTableLayout extends Table
{
    protected $target = 'orders';

    protected function columns(): iterable
    {
        return [
            TD::make('id', 'ID')
                ->filter(TD::FILTER_TEXT)
                ->sort(),

            TD::make('name', __('platform.orders.fields.name'))
                ->filter(TD::FILTER_TEXT),

            TD::make('phone', __('platform.orders.fields.phone'))
                ->filter(TD::FILTER_TEXT),

            TD::make('region_id', __('platform.orders.fields.region'))
                ->render(fn (Order $order) => $order->region?->name ?? '—'),

            TD::make('total_amount', __('platform.orders.fields.total_amount'))
                ->render(fn (Order $order) =>
                    number_format((float) $order->total_amount, 2, '.', ' ') . ' ₽'
                )
                ->sort(),

            TD::make('has_on_request', __('platform.orders.fields.has_on_request'))
                ->render(fn (Order $order) =>
                    $order->has_on_request
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                ),

            TD::make('created_at', __('platform.common.created_at'))
                ->render(fn (Order $order) =>
                    $order->created_at?->format('d.m.Y H:i')
                )
                ->filter(TD::FILTER_DATE_RANGE)
                ->sort(),

            TD::make('is_send_telegram', __('platform.orders.fields.is_send_telegram'))
                ->render(fn (Order $order) =>
                    $order->is_send_telegram
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                )
                ->sort(),

            TD::make('is_send_email', __('platform.orders.fields.is_send_email'))
                ->render(fn (Order $order) =>
                    $order->is_send_email
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                )
                ->sort(),

            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(fn (Order $order) =>
                    Link::make(__('platform.common.view'))
                        ->route('platform.orders.view', $order)
                        ->icon('bs.eye')
                ),
        ];
    }
}
