<?php

declare(strict_types=1);

namespace App\Infrastructure\Mail\Messages;

use App\Domain\Request\Models\RequestMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

final class RequestMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public RequestMessage $request
    ) {}

    public function build(): self
    {
        return $this
            ->subject("Новая заявка №{$this->request->id}")
            ->view('emails.request-message');
    }
}
