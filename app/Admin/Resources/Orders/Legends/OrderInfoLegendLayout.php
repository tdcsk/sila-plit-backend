<?php

declare(strict_types=1);

namespace App\Admin\Resources\Orders\Legends;

use App\Domain\Order\Models\Order;
use Orchid\Screen\Layouts\Legend;
use Orchid\Screen\Sight;

final class OrderInfoLegendLayout extends Legend
{
    protected $target = 'order';

    protected $title = '';

    public function __construct(
        private readonly Order $order,
    ) {
        $this->title = __('platform.orders.blocks.info.title');
    }

    protected function columns(): iterable
    {
        return [
            Sight::make('id', __('platform.orders.fields.id')),

            Sight::make('name', __('platform.orders.fields.name')),

            Sight::make('phone', __('platform.orders.fields.phone')),

            Sight::make('region', __('platform.orders.fields.region'))
                ->render(fn () => $this->order->region?->name ?? '—'),

            Sight::make('comment', __('platform.orders.fields.comment'))
                ->render(fn () => $this->order->comment
                    ? nl2br(e($this->order->comment))
                    : '—'
                ),

            Sight::make('total_amount', __('platform.orders.fields.total_amount'))
                ->render(fn () =>
                    '<strong>' .
                    number_format((float) $this->order->total_amount, 2, '.', ' ') .
                    ' ₽</strong>'
                ),

            Sight::make('has_on_request', __('platform.orders.fields.has_on_request'))
                ->render(fn () => $this->order->has_on_request
                    ? __('platform.common.yes')
                    : __('platform.common.no')
                ),

            Sight::make('is_send_telegram', __('platform.orders.fields.is_send_telegram'))
                ->render(fn () => $this->order->is_send_telegram
                    ? __('platform.common.yes')
                    : __('platform.common.no')
                ),

            Sight::make('is_send_email', __('platform.orders.fields.is_send_email'))
                ->render(fn () => $this->order->is_send_email
                    ? __('platform.common.yes')
                    : __('platform.common.no')
                ),

            Sight::make('created_at', __('platform.common.created_at'))
                ->render(fn () =>
                    $this->order->created_at?->format('d.m.Y H:i')
                ),
        ];
    }
}
