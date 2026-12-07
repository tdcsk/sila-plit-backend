<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Subcategory;

use App\Domain\Catalog\Models\Category;
use App\Domain\Catalog\Models\Subcategory;
use Illuminate\Support\Facades\DB;

final class CreateSubcategoryAction
{
    /**
     * @param array<string,mixed> $data
     */
    public function run(Category $category, array $data): Subcategory
    {
        return DB::transaction(function () use ($category, $data): Subcategory {
            $subcategoryData = (array) ($data['subcategory'] ?? []);

            return Subcategory::query()->create([
                'category_id' => $category->id,
                'h1'          => (string) $subcategoryData['h1'],
                'slug'        => $subcategoryData['slug'] ?? null,
                'seo_title'   => $subcategoryData['seo_title'] ?? null,
                'seo_description' => $subcategoryData['seo_description'] ?? null,
                'helper_title' => $subcategoryData['helper_title'] ?? null,
                'helper_description' => $subcategoryData['helper_description'] ?? null,
                'helper_list' => $subcategoryData['helper_list'] ?? [],
                'preview_attachment_id' =>
                    $subcategoryData['preview_attachment_id'] ?? null,
                'sort_order' =>
                    (int) ($subcategoryData['sort_order'] ?? 0),
                'is_active' =>
                    (bool) ($subcategoryData['is_active'] ?? false),
            ]);
        });
    }
}
