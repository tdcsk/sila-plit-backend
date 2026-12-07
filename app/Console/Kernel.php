<?php

declare(strict_types=1);

namespace App\Console;

use App\Domain\Catalog\Console\InitProductSearch;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Если у тебя авто-дискавери команд не включено/не работает — оставь тут явно.
     *
     * @var array<int, class-string>
     */
    protected $commands = [
        InitProductSearch::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
