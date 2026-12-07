<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Domain\Region\Services\RegionService;
use Closure;
use Illuminate\Http\Request;

class SetRegionFromHeader
{
    public function __construct(
        private readonly RegionService $regionService,
    ) {}

    public function handle(Request $request, Closure $next)
    {
        $region = $this->regionService->resolveFromRequest($request);

        app()->instance('currentRegion', $region);

        return $next($request);
    }
}
