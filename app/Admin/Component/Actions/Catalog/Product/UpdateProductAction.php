<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Product;

use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\ProductRelated;
use App\Domain\Catalog\Models\Unit;
use App\Domain\Catalog\Services\Product\ProductCacheService;
use App\Domain\Catalog\Services\Product\ProductRelatedGenerator;
use Illuminate\Support\Facades\DB;

final class UpdateProductAction
{
    public function __construct(
        private readonly ProductCacheService $cache,
        private readonly ProductRelatedGenerator $generator,
    ) {}

    public function run(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $payload = $data['product'];

            $before = $this->snapshotSignificantFields($product);

            $product->update([
                'h1' => $payload['h1'],
                'slug' => $payload['slug'] ?? null,
                'sku' => $payload['sku'] ?? null,
                'seo_title' => $payload['seo_title'] ?? null,
                'seo_description' => $payload['seo_description'] ?? null,
                'description' => $payload['description'] ?? null,
                'sort_order' => $payload['sort_order'] ?? 0,
                'sale_percent' => $payload['sale_percent'] ?? 0,
                'is_active' => $payload['is_active'] ?? false,
                'in_stock' => $payload['in_stock'] ?? false,
                'brand_id' => $payload['brand_id'] ?? null,
                'material_id' => $payload['material_id'] ?? null,
            ]);

            $product->subcategories()->sync([
                $payload['subcategory_id']
            ]);

            $product->meta()->delete();

            $this->syncMeta($product, $payload['meta'] ?? []);
            $this->syncDimensions($product, $payload['dimensions'] ?? null);
            $this->syncRelated($product, $payload['related_ids'] ?? []);

            $after = $this->snapshotSignificantFields($product->fresh());

            if ($before !== $after) {
                $this->generator->forProduct($product);
            }

            $this->cache->bumpVersion();

            return $product;
        });
    }

    private function syncRelated(Product $product, array $ids): void
    {
        ProductRelated::query()
            ->where('product_id', $product->id)
            ->where('source', ProductRelated::SOURCE_MANUAL)
            ->delete();

        if ($ids === []) {
            return;
        }

        ProductRelated::query()
            ->where('product_id', $product->id)
            ->whereIn('related_product_id', $ids)
            ->delete();

        $now = now();
        $rows = [];
        $position = 0;

        foreach ($ids as $relatedId) {
            $rows[] = [
                'product_id' => $product->id,
                'related_product_id' => (int) $relatedId,
                'position' => $position++,
                'source' => ProductRelated::SOURCE_MANUAL,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        ProductRelated::query()->insert($rows);
    }

    /**
     * Снимок полей, изменение которых требует регенерации auto-связей.
     */
    private function snapshotSignificantFields(Product $product): array
    {
        $product->loadMissing(['dimensions', 'subcategories', 'groups']);

        return [
            'brand_id'       => $product->brand_id,
            'material_id'    => $product->material_id,
            'dimensions'     => $product->dimensions?->only([
                'length_from', 'length_to', 'length_unit_id',
                'width_from',  'width_to',  'width_unit_id',
                'depth_from',  'depth_to',  'depth_unit_id',
            ]),
            'subcategory_ids' => $product->subcategories->pluck('id')->sort()->values()->all(),
            'group_ids'       => $product->groups->pluck('id')->sort()->values()->all(),
        ];
    }

    private function syncMeta(Product $product, array $rows): void
    {
        foreach ($rows as $row) {
            $product->meta()->create([
                'key' => $row['key'],
                'value' => $row['value'],
                'is_full' => $row['is_full'] ?? false,
                'sort_order' => $row['sort_order'] ?? 0,
            ]);
        }
    }

    private function syncDimensions(Product $product, ?array $dim): void
    {
        if (!$dim || !$this->hasAnyDimensionValue($dim)) {
            if (method_exists($product, 'dimensions')) {
                $product->dimensions()->delete();
            }
            return;
        }
        $systemUnitId = Unit::system()?->id;

        $data = [
            'length_from'    => $dim['length_from']    ?? null,
            'length_to'      => $dim['length_to']      ?? null,
            'length_unit_id' => $systemUnitId,

            'width_from'    => $dim['width_from']    ?? null,
            'width_to'      => $dim['width_to']      ?? null,
            'width_unit_id' => $systemUnitId,

            'depth_from'    => $dim['depth_from']    ?? null,
            'depth_to'      => $dim['depth_to']      ?? null,
            'depth_unit_id' => $systemUnitId,
        ];

        $product->dimensions()->updateOrCreate(
            ['product_id' => $product->id],
            $data,
        );
    }

    private function hasAnyDimensionValue(array $dim): bool
    {
        foreach ($dim as $value) {
            if ($value !== null && $value !== '') {
                return true;
            }
        }

        return false;
    }
}
