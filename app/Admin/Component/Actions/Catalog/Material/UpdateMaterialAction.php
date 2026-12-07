<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Material;

use App\Domain\Catalog\Models\Material;
use Illuminate\Support\Facades\DB;

final class UpdateMaterialAction
{
    public function run(Material $material, array $data): Material
    {
        return DB::transaction(function () use ($material, $data): Material {
            $materialData = (array) ($data['material'] ?? []);

            $material->update([
                'title' => (string) $materialData['title'],
                'slug' => $materialData['slug'] ?? $material->slug,
                'sort_order' => (int) ($materialData['sort_order'] ?? 0),
                'is_active' => (bool) ($materialData['is_active'] ?? false),
            ]);

            return $material->refresh();
        });
    }
}
