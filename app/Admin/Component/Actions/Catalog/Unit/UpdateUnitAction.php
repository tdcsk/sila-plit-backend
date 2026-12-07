<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Unit;

use App\Domain\Catalog\Models\Unit;
use Illuminate\Support\Facades\DB;

final class UpdateUnitAction
{
    public function run(Unit $unit, array $data): Unit
    {
        return DB::transaction(function () use ($unit, $data): Unit {

            $unitData = (array)($data['unit'] ?? []);

            $unit->update([
                'title' => (string)$unitData['title'],
                'slug' => $unitData['slug'] ?? $unit->slug,
                'sort_order' => (int)($unitData['sort_order'] ?? 0),
                'is_active' => (bool)($unitData['is_active'] ?? false),
            ]);

            return $unit->refresh();
        });
    }
}
