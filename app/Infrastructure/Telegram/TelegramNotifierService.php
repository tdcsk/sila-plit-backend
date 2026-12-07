<?php

declare(strict_types=1);

namespace App\Infrastructure\Telegram;

use App\Infrastructure\Telegram\Exceptions\TelegramSendException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class TelegramNotifierService
{
    private const LOG_CHANNEL = 'telegram-send';

    public function send(string $text, string $parseMode = 'HTML'): void
    {
        $token   = config('services.telegram.token');
        $chatId  = config('services.telegram.chat_id');
        $topicId = config('services.telegram.topic_id');

        if (!$token || !$chatId) {
            Log::channel(self::LOG_CHANNEL)->error(
                'Telegram config missing'
            );

            throw new TelegramSendException(
                'Telegram configuration missing'
            );
        }

        try {
            $response = Http::timeout(10)->post(
                "https://api.telegram.org/bot{$token}/sendMessage",
                array_filter([
                    'chat_id' => $chatId,
                    'text' => $text,
                    'parse_mode' => $parseMode,
                    'reply_to_message_id' => $topicId,
                ])
            );

            if ($response->failed()) {
                Log::channel(self::LOG_CHANNEL)->error(
                    'Telegram API error',
                    [
                        'status' => $response->status(),
                        'body'   => $response->body(),
                    ]
                );

                throw new TelegramSendException(
                    'Telegram API returned error: ' . $response->body()
                );
            }

            Log::channel(self::LOG_CHANNEL)->info(
                'Telegram message sent',
                [
                    'response' => $response->json(),
                ]
            );
        } catch (\Throwable $e) {
            Log::channel(self::LOG_CHANNEL)->error(
                'Telegram send exception',
                [
                    'error' => $e->getMessage(),
                ]
            );

            throw new TelegramSendException(
                'Telegram send failed',
                previous: $e
            );
        }
    }
}
