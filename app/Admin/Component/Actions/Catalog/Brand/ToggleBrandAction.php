<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Catalog\Brand;

use App\Domain\Catalog\Models\Brand;
use Illuminate\Support\Facades\DB;

final class ToggleBrandAction
{
    public function run(Brand $brand): Brand
    {
        return DB::transaction(function () use ($brand): Brand {
            $brand->update([
                'is_active' => !$brand->is_active,
            ]);

            return $brand->refresh();
        });
    }
}
