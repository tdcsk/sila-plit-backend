<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Brand;

use App\Domain\Catalog\Models\Brand;
use Illuminate\Support\Facades\DB;

final class CreateBrandAction
{
    /**
     * @param array<string,mixed> $data
     */
    public function run(array $data): Brand
    {
        return DB::transaction(function () use ($data): Brand {
            $brandData = (array) ($data['brand'] ?? []);

            return Brand::query()->create([
                'title' => (string) $brandData['title'],
                'slug' => $brandData['slug'] ?? null,
                'sort_order' => (int) ($brandData['sort_order'] ?? 0),
                'is_active' => (bool) ($brandData['is_active'] ?? false),
            ]);
        });
    }
}
