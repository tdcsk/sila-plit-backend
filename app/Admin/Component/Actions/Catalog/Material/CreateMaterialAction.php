<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Material;

use App\Domain\Catalog\Models\Material;
use Illuminate\Support\Facades\DB;

final class CreateMaterialAction
{
    public function run(array $data): Material
    {
        return DB::transaction(function () use ($data): Material {
            $materialData = (array) ($data['material'] ?? []);

            return Material::query()->create([
                'title' => (string) $materialData['title'],
                'slug' => $materialData['slug'] ?? null,
                'sort_order' => (int) ($materialData['sort_order'] ?? 0),
                'is_active' => (bool) ($materialData['is_active'] ?? false),
            ]);
        });
    }
}
