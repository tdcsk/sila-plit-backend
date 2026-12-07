<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Catalog\Models\Unit;
use Illuminate\Database\Seeder;

final class SystemUnitSeeder extends Seeder
{
    public function run(): void
    {
        $mm = Unit::firstOrCreate(
            ['slug' => 'mm'],
            [
                'title'      => 'мм',
                'is_active'  => true,
                'sort_order' => 0,
            ]
        );

        Unit::query()
            ->where('is_system', true)
            ->where('id', '!=', $mm->id)
            ->update(['is_system' => false]);

        if (!$mm->is_system) {
            $mm->update(['is_system' => true]);
        }

        $this->command?->info("Системная единица: {$mm->slug} (#{$mm->id})");
    }
}
