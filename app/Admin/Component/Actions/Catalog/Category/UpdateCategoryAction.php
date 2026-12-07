<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Category;

use App\Domain\Catalog\Models\Category;
use Illuminate\Support\Facades\DB;

final class UpdateCategoryAction
{
    /**
     * @param array<string,mixed> $data
     */
    public function run(Category $category, array $data): Category
    {
        return DB::transaction(function () use ($category, $data): Category {
            $categoryData = (array) ($data['category'] ?? []);

            $category->update([
                'h1' => (string) $categoryData['h1'],
                'slug' => $categoryData['slug'] ?? $category->slug,
                'seo_title' => $categoryData['seo_title'] ?? null,
                'seo_description' => $categoryData['seo_description'] ?? null,
                'helper_title' => $categoryData['helper_title'] ?? null,
                'helper_description' => $categoryData['helper_description'] ?? null,
                'helper_list' => $categoryData['helper_list'] ?? [],
                'preview_attachment_id' => $categoryData['preview_attachment_id'] ?? null,
                'sort_order' => (int) ($categoryData['sort_order'] ?? 0),
                'is_active' => (bool) ($categoryData['is_active'] ?? false),
            ]);

            return $category->refresh();
        });
    }
}
