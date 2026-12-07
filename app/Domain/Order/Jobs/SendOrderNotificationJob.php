<?php

declare(strict_types=1);

namespace App\Domain\Order\Jobs;

use App\Domain\Order\Models\Order;
use App\Domain\Order\Models\OrderItem;
use App\Infrastructure\Mail\MailNotifierService;
use App\Infrastructure\Mail\Messages\OrderMail;
use App\Infrastructure\Telegram\TelegramNotifierService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

final class SendOrderNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private const LOG_CHANNEL = 'telegram-send';

    public int $tries = 3;
    public int $timeout = 15;

    public function __construct(
        private readonly int $orderId,
    ) {}

    public function handle(
        TelegramNotifierService $telegram,
        MailNotifierService $mail,
    ): void {
        $order = Order::query()
            ->with(['items', 'region'])
            ->find($this->orderId);

        if (!$order) {
            return;
        }

        try {
            $telegram->send(
                text: $this->formatMessage($order),
                parseMode: 'HTML',
            );

            $order->update(['is_send_telegram' => true]);

            $mail->send(
                config('services.order_notifications.emails'),
                new OrderMail($order),
            );

            $order->update(['is_send_email' => true]);
        } catch (\Throwable $e) {
            Log::channel(self::LOG_CHANNEL)->error('Order notification failed', [
                'order_id' => $this->orderId,
                'error'    => $e->getMessage(),
            ]);
        }
    }

    private function formatMessage(Order $order): string
    {
        $lines = [];
        $lines[] = "🛒 <b>Новый заказ №{$order->id}</b>";
        $lines[] = '';
        $lines[] = '<b>Имя:</b> ' . e($order->name);
        $lines[] = '<b>Телефон:</b> ' . e($order->phone);

        if ($order->region) {
            $lines[] = '<b>Регион:</b> ' . e($order->region->name);
        }

        if ($order->comment) {
            $lines[] = '<b>Комментарий:</b> ' . e($order->comment);
        }

        $lines[] = '';
        $lines[] = '<b>Позиции:</b>';

        /** @var OrderItem $item */
        foreach ($order->items as $item) {
            $lines[] = $this->formatItem($item);
        }

        $lines[] = '';
        $lines[] = '<b>Итого: ' . $this->formatMoney($order->total_amount) . ' ₽</b>';

        if ($order->has_on_request) {
            $lines[] = '<i>⚠ Есть позиции по запросу — сумма ориентировочная</i>';
        }

        return implode("\n", $lines);
    }

    private function formatItem(OrderItem $item): string
    {
        $unit = $item->unit_name ? ' ' . e($item->unit_name) : '';

        if ($item->is_on_request) {
            return sprintf(
                "• %s (SKU: %s)\n   %d%s × по запросу",
                e($item->product_h1),
                e($item->product_sku),
                $item->quantity,
                $unit,
            );
        }

        return sprintf(
            "• %s (SKU: %s)\n   %d%s × %s ₽ = %s ₽",
            e($item->product_h1),
            e($item->product_sku),
            $item->quantity,
            $unit,
            $this->formatMoney($item->unit_price),
            $this->formatMoney($item->subtotal),
        );
    }

    private function formatMoney(string|float|null $value): string
    {
        return number_format((float) ($value ?? 0), 2, '.', ' ');
    }
}
