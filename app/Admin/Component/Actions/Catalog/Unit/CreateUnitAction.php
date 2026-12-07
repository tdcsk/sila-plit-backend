<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Unit;

use App\Domain\Catalog\Models\Unit;
use Illuminate\Support\Facades\DB;

final class CreateUnitAction
{
    public function run(array $data): Unit
    {
        return DB::transaction(function () use ($data): Unit {

            $unitData = (array)($data['unit'] ?? []);

            return Unit::query()->create([
                'title' => (string)$unitData['title'],
                'slug' => $unitData['slug'] ?? null,
                'sort_order' => (int)($unitData['sort_order'] ?? 0),
                'is_active' => (bool)($unitData['is_active'] ?? false),
            ]);
        });
    }
}
