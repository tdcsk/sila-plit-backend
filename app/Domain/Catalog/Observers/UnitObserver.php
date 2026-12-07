<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Observers;

use App\Domain\Catalog\Jobs\RebuildPriceTemplateJob;
use App\Domain\Catalog\Models\Unit;

final class UnitObserver
{
    public function saved(Unit $unit): void
    {
        RebuildPriceTemplateJob::dispatch();
    }

    public function deleted(Unit $unit): void
    {
        RebuildPriceTemplateJob::dispatch();
    }
}
