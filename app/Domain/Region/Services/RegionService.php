<?php

declare(strict_types=1);

namespace App\Domain\Region\Services;

use App\Domain\Region\Models\Region;
use Illuminate\Http\Request;

final class RegionService
{
    public function resolveFromRequest(Request $request): Region
    {
        $header = $request->header('X-Region');

        if ($header) {
            $region = Region::query()
                ->where('code', $header)
                ->where('is_active', true)
                ->first();

            if ($region) {
                return $region;
            }
        }

        return Region::query()
            ->where('is_default', true)
            ->firstOrFail();
    }
}
