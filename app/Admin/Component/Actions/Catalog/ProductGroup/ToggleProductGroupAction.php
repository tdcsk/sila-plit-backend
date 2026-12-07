<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\ProductGroup;

use App\Domain\Catalog\Models\ProductGroup;
use Illuminate\Support\Facades\DB;

final class ToggleProductGroupAction
{
    public function run(ProductGroup $group): ProductGroup
    {
        return DB::transaction(function () use ($group): ProductGroup {
            $group->update([
                'is_active' => !$group->is_active,
            ]);

            return $group->refresh();
        });
    }
}
