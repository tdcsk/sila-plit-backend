<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Material;

use App\Domain\Catalog\Models\Material;
use Illuminate\Support\Facades\DB;

final class ToggleMaterialAction
{
    public function run(Material $material): Material
    {
        return DB::transaction(function () use ($material): Material {
            $material->update([
                'is_active' => !$material->is_active,
            ]);

            return $material->refresh();
        });
    }
}
