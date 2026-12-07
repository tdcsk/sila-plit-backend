<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Request\Enums\RequestTypeEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class UpdateRequestOrderTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('requests')
            ->where('type', 'order')
            ->update([
                'type' => RequestTypeEnum::ORDER_ONE_CLICK->value,
            ]);
    }
}
