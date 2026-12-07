<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Region\Models\Region;
use Illuminate\Database\Seeder;

final class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            [
                'code'       => 'msk',
                'name'       => 'Москва',
                'is_active'  => true,
                'is_default' => true,
                'sort_order' => 1,
            ],
            [
                'code'       => 'spb',
                'name'       => 'Санкт-Петербург',
                'is_active'  => true,
                'is_default' => false,
                'sort_order' => 2,
            ],
        ];

        foreach ($regions as $region) {
            Region::updateOrCreate(
                ['code' => $region['code']],
                $region
            );
        }
    }
}
