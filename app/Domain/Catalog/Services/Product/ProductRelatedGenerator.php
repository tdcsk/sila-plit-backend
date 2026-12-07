<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Product;

use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\ProductRelated;
use App\Domain\Catalog\Repositories\ProductRelatedRepository;
use Illuminate\Support\Facades\DB;

final class ProductRelatedGenerator
{
    private const TARGET_COUNT = 6;
    private const STEP1_THINNER = 1;
    private const STEP1_THICKER = 2;
    private const STEP2_ALTERNATIVE = 1;

    public function __construct(
        private readonly ProductRelatedRepository $repository,
    ) {}

    /**
     * Регенерирует автосвязи для одного товара.
     * Ручные связи (source = manual) не удаляются.
     *
     * @return int количество сгенерированных auto-связей
     */
    public function forProduct(Product $product): int
    {
        return DB::transaction(function () use ($product) {

            // 1. Собираем существующие manual-связи — они остаются нетронутыми
            $manualIds = ProductRelated::query()
                ->where('product_id', $product->id)
                ->where('source', ProductRelated::SOURCE_MANUAL)
                ->pluck('related_product_id')
                ->all();

            // 2. Сносим все auto-связи, будем перегенерировать
            ProductRelated::query()
                ->where('product_id', $product->id)
                ->where('source', ProductRelated::SOURCE_AUTO)
                ->delete();

            // 3. Собираем кандидатов по алгоритму
            $context = $this->repository->resolveContext($product);
            $collected = collect();
            $excludeIds = [$product->id, ...$manualIds];

            // Шаг 1
            $step1 = $this->repository->sameSeriesOtherDepth(
                $product, $context, $excludeIds,
                self::STEP1_THINNER, self::STEP1_THICKER,
            );
            $collected = $collected->concat($step1);
            $excludeIds = [...$excludeIds, ...$step1->pluck('id')->all()];

            // Шаг 2
            if ($collected->count() < self::TARGET_COUNT) {
                $step2 = $this->repository->alternativeSameSize(
                    $product, $context, $excludeIds,
                    self::STEP2_ALTERNATIVE,
                );
                $collected = $collected->concat($step2);
                $excludeIds = [...$excludeIds, ...$step2->pluck('id')->all()];
            }

            // Шаг 3
            $need = self::TARGET_COUNT - $collected->count();

            if ($need > 0) {
                $step3 = $this->repository->sameSeriesByDepthProximity(
                    $product, $context, $excludeIds, $need,
                );
                $collected = $collected->concat($step3);
            }

            // 4. Сохраняем
            $now = now();
            $rows = [];
            $position = $this->nextPositionAfterManual($product->id);

            foreach ($collected->take(self::TARGET_COUNT) as $related) {
                $rows[] = [
                    'product_id' => $product->id,
                    'related_product_id' => $related->id,
                    'position' => $position++,
                    'source' => ProductRelated::SOURCE_AUTO,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if ($rows !== []) {
                ProductRelated::query()->insert($rows);
            }

            return count($rows);
        });
    }

    /**
     * Массовая регенерация по подкатегории.
     * Возвращает статистику: сколько товаров обработано, сколько связей создано.
     */
    public function forSubcategory(int $subcategoryId): array
    {
        $productIds = Product::query()
            ->active()
            ->whereHas('subcategories', fn ($q) => $q->where('subcategories.id', $subcategoryId))
            ->pluck('id');

        $processed = 0;
        $created = 0;

        foreach ($productIds as $id) {
            $product = Product::find($id);

            if (!$product) {
                continue;
            }

            $created += $this->forProduct($product);
            $processed++;
        }

        return [
            'processed' => $processed,
            'created' => $created,
        ];
    }

    private function nextPositionAfterManual(int $productId): int
    {
        $max = ProductRelated::query()
            ->where('product_id', $productId)
            ->where('source', ProductRelated::SOURCE_MANUAL)
            ->max('position');

        return $max === null ? 0 : (int) $max + 1;
    }
}
