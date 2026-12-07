<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Jobs;

use App\Infrastructure\PriceTemplate\PriceTemplateGenerator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class RebuildPriceTemplateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        $this->onQueue('exports');
    }

    public function handle(PriceTemplateGenerator $generator): void
    {
        $generator->generate();
    }
}
