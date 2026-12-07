<?php

namespace App\Domain\Catalog\Console;

use Illuminate\Console\Command;
use Meilisearch\Client;

final class InitProductSearch extends Command
{
    protected $signature = 'search:init-products';

    public function handle(): int
    {
        $client = app(Client::class);
        $index = $client->index('products');

        $index->updateSearchableAttributes([
            'h1',
        ]);

        $index->updateFilterableAttributes([
            'is_active',
            'has_active_subcategory',
            'subcategory_ids',
            'category_ids',
        ]);

        $this->info('Products index initialized');

        return self::SUCCESS;
    }
}
