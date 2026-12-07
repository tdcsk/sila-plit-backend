<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\ProductGroup;

use App\Domain\Catalog\Models\ProductGroup;
use App\Domain\Catalog\Models\Subcategory;
use Illuminate\Support\Facades\DB;

final class CreateProductGroupAction
{
    public function run(Subcategory $subcategory, array $data): ProductGroup
    {
        return DB::transaction(function () use ($subcategory, $data): ProductGroup {
            $groupData = (array) ($data['group'] ?? []);

            $group = ProductGroup::query()->create([
                'subcategory_id' => $subcategory->id,
                'h1' => (string) $groupData['h1'],
                'slug' => $groupData['slug'] ?? null,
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
