<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Jobs;

use App\Domain\Catalog\Services\Product\ProductCacheService;
use App\Domain\Catalog\Services\Product\ProductRelatedGenerator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

final class GenerateRelatedForSubcategoryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 600;

    public function __construct(
        private readonly int $subcategoryId,
    ) {}

    public function handle(
        ProductRelatedGenerator $generator,
        ProductCacheService $cache,
    ): void {
        try {
            $stats = $generator->forSubcategory($this->subcategoryId);

            $cache->bumpVersion();

            Log::info('Related products regenerated for subcategory', [
                'subcategory_id' => $this->subcategoryId,
                'processed' => $stats['processed'],
                'created' => $stats['created'],
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to generate related for subcategory', [
                'subcategory_id' => $this->subcategoryId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
