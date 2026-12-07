<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (config('app.seed_run') === true) {
            $this->call([
                SocialLinkSeeder::class,
                AdminSeeder::class,
                RegionSeeder::class,
                ProductTagSeeder::class,
                SystemMediaSeeder::class,
                UpdateRequestOrderTypeSeeder::class,
                SystemUnitSeeder::class,
            ]);
        }
    }
}
