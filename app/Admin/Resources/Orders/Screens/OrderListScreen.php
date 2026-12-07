<?php

declare(strict_types=1);

namespace App\Admin\Resources\Orders\Screens;

use App\Admin\Resources\Orders\Layouts\OrderTableLayout;
use App\Domain\Order\Models\Order;
use Orchid\Screen\Screen;

final class OrderListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.orders.view'];
    }

    public function name(): ?string
    {
        return __('platform.orders.screens.list.title');
    }

    public function description(): ?string
    {
        return __('platform.orders.screens.list.description');
    }

    public function query(): array
    {
        return [
            'orders' => Order::query()
                ->with('region')
                ->filters()
                ->orderByDesc('id')
                ->paginate(),
        ];
    }

    public function layout(): array
    {
        return [
            OrderTableLayout::class,
        ];
    }
}
