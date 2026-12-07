<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Console;

use App\Domain\Catalog\Models\PriceList;
use App\Domain\Catalog\Jobs\ImportPriceListJob;
use Illuminate\Console\Command;

final class ImportPriceListCommand extends Command
{
    protected $signature = 'price:import {file} {--region=}';
    protected $description = 'Import price list file';

    public function handle(): int
    {
        $file = $this->argument('file');

        if (!is_file($file)) {
            $this->error('File not found');
            return self::FAILURE;
        }

        $priceList = PriceList::create([
            'name' => basename($file),
            'file_path' => $file,
            'status' => 'processing',
        ]);

        ImportPriceListJob::dispatch($priceList->id)
            ->onQueue('imports');

        $this->info('Import queued.');

        return self::SUCCESS;
    }
}
