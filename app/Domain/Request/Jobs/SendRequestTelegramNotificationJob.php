<?php

declare(strict_types=1);

namespace App\Domain\Request\Jobs;

use App\Domain\Request\Models\RequestMessage;
use App\Infrastructure\Mail\MailNotifierService;
use App\Infrastructure\Mail\Messages\RequestMessageMail;
use App\Infrastructure\Telegram\TelegramNotifierService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

final class SendRequestTelegramNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private const LOG_CHANNEL = 'telegram-send';

    public int $tries = 3;
    public int $timeout = 15;

    public function __construct(
        private readonly int $requestId,
    ) {}

    public function handle(TelegramNotifierService $telegram, MailNotifierService $mail): void
    {
        $request = RequestMessage::query()
            ->find($this->requestId);

        if (!$request) {
            return;
        }

        try {
            $telegram->send(
                text: $this->formatMessage($request),
                parseMode: 'HTML'
            );

            $request->update(['is_send_telegram' => true]);

            $mail->send(
                config('services.request_notifications.emails'),
                new RequestMessageMail($request)
            );
        } catch (\Throwable $e) {
            Log::channel(self::LOG_CHANNEL)->error('Telegram notification failed', [
                'request_id' => $this->requestId,
                'error' => $e->getMessage(),
            ]);

            $request->update(['is_send_telegram' => false]);
        }
    }

    private function formatMessage(RequestMessage $request): string
    {
        $type = $request->type;

        $metaFormatted = $type->formatMeta($request->meta ?? []);

        $metaText = '';

        foreach ($metaFormatted as $label => $value) {
            $safeLabel = e($label);

            $metaText .= "<b>{$safeLabel}:</b> {$value}\n";
        }

        return
            "🔥 <b>Новая заявка №{$request->id}</b>\n\n" .
            "<b>Тип:</b> " . e($type->label()) . "\n" .
            "<b>Имя:</b> " . e($request->name) . "\n" .
            "<b>Телефон:</b> " . e($request->phone) . "\n\n" .
            $metaText;
    }
}
