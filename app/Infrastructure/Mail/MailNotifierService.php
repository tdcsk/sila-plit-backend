<?php

declare(strict_types=1);

namespace App\Infrastructure\Mail;

use App\Infrastructure\Mail\Exceptions\MailSendException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Mailable;

final class MailNotifierService
{
    private const LOG_CHANNEL = 'mail-send';

    /**
     * Отправить письмо.
     */
    public function send(array|string $to, Mailable $mailable): void
    {
        try {
            Mail::to($to)->send($mailable);

            Log::channel(self::LOG_CHANNEL)->info(
                'Mail sent successfully',
                [
                    'to' => $to,
                    'mailable' => $mailable::class,
                ]
            );

        } catch (\Throwable $e) {
            Log::channel(self::LOG_CHANNEL)->error(
                'Mail send exception',
                [
                    'to' => $to,
                    'mailable' => $mailable::class,
                    'error' => $e->getMessage(),
                ]
            );

            throw new MailSendException(
                'Mail send failed',
                previous: $e
            );
        }
    }
}
