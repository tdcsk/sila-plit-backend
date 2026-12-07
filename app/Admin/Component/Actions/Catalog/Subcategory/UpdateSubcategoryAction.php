<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Subcategory;

use App\Domain\Catalog\Models\Subcategory;
use Illuminate\Support\Facades\DB;

final class UpdateSubcategoryAction
{
    /**
     * @param array<string,mixed> $data
     */
    public function run(Subcategory $subcategory, array $data): Subcategory
    {
        return DB::transaction(function () use ($subcategory, $data): Subcategory {
            $subcategoryData = (array) ($data['subcategory'] ?? []);

            $subcategory->update([
                'h1'          => (string) $subcategoryData['h1'],
                'slug'        => $subcategoryData['slug'] ?? $subcategory->slug,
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

            return $subcategory->refresh();
        });
    }
}
