<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\ProductGroup;

use App\Domain\Catalog\Models\ProductGroup;
use Illuminate\Support\Facades\DB;

final class UpdateProductGroupAction
{
    public function run(ProductGroup $group, array $data): ProductGroup
    {
        return DB::transaction(function () use ($group, $data): ProductGroup {
            $groupData = (array) ($data['group'] ?? []);

            $group->update([
                'h1' => (string) $groupData['h1'],
                'slug' => $groupData['slug'] ?? $group->slug,
                'helper_title' => $groupData['helper_title'] ?? null,
                'helper_description' => $groupData['helper_description'] ?? null,
                'helper_list' => $groupData['helper_list'] ?? [],
                'sort_order' => (int) ($groupData['sort_order'] ?? 0),
                'is_active' => (bool) ($groupData['is_active'] ?? false),
            ]);

            $productIds = $groupData['products'] ?? [];

            $group->products()->sync(
                collect($productIds)->mapWithKeys(
                    fn ($id) => [$id => ['sort_order' => 0]]
                )->toArray()
            );

            return $group->refresh();
        });
    }
}
