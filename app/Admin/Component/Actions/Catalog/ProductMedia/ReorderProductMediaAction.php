<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\ProductMedia;

use App\Domain\Catalog\Models\ProductMedia;
use Illuminate\Support\Facades\DB;

final class ReorderProductMediaAction
{
    /**
     * @param array<int,int> $orderedIds [sort => media_id]
     */
    public function run(array $orderedIds): void
    {
        DB::transaction(function () use ($orderedIds): void {
            foreach ($orderedIds as $sort => $id) {
                ProductMedia::whereKey((int) $id)
                    ->update(['sort_order' => (int) $sort]);
            }
        });
    }
}
