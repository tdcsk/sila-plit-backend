<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Unit;

use App\Domain\Catalog\Models\Unit;
use Illuminate\Support\Facades\DB;

final class ToggleUnitAction
{
    public function run(Unit $unit): Unit
    {
        return DB::transaction(function () use ($unit): Unit {

            $unit->update([
                'is_active' => !$unit->is_active,
            ]);

            return $unit->refresh();
        });
    }
}
