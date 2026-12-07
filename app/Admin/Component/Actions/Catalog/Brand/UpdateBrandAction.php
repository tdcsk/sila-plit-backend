<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Brand;

use App\Domain\Catalog\Models\Brand;
use Illuminate\Support\Facades\DB;

final class UpdateBrandAction
{
    /**
     * @param array<string,mixed> $data
     */
    public function run(Brand $brand, array $data): Brand
    {
        return DB::transaction(function () use ($brand, $data): Brand {
            $brandData = (array) ($data['brand'] ?? []);

            $brand->update([
                'title' => (string) $brandData['title'],
                'slug' => $brandData['slug'] ?? $brand->slug,
                'sort_order' => (int) ($brandData['sort_order'] ?? 0),
                'is_active' => (bool) ($brandData['is_active'] ?? false),
            ]);

            return $brand->refresh();
        });
    }
}
