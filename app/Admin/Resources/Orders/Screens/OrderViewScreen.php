<?php

declare(strict_types=1);

namespace App\Admin\Resources\Orders\Screens;

use App\Admin\Resources\Orders\Layouts\OrderItemsTableLayout;
use App\Admin\Resources\Orders\Legends\OrderInfoLegendLayout;
use App\Domain\Order\Models\Order;
use Orchid\Screen\Screen;

final class OrderViewScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.orders.view'];
    }

    public function name(): ?string
    {
        return __('platform.orders.screens.view.title');
    }

    public function query(Order $order): array
    {
        $order->load([
            'region',
            'items.product.media',
        ]);

        return [
            'order' => $order,
            'items' => $order->items,
        ];
    }

    public function layout(): array
    {
        return [
            new OrderInfoLegendLayout(
                request()->route('order')
            ),
            OrderItemsTableLayout::class,
        ];
    }
}
