<?php

use App\Domain\Region\Models\Region;

if (!function_exists('current_region')) {
    function current_region(): ?Region
    {
        return app()->has('currentRegion')
            ? app('currentRegion')
            : null;
    }
}
