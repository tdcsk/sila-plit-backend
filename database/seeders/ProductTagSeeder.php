<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domain\Catalog\Models\Tag;
use App\Domain\Catalog\Enums\ProductTagEnum;

final class ProductTagSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ProductTagEnum::cases() as $enum) {
            Tag::query()->updateOrCreate(
                ['slug' => $enum->value],
                [
                    'title'     => $enum->label(),
                    'is_system' => $enum->isSystem(),
                ]
            );
        }
    }
}
