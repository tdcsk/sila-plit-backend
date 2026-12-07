<?php

declare(strict_types=1);

namespace App\Infrastructure\PriceTemplate;

use App\Domain\Catalog\Services\Price\PriceTemplateDataService;

final class PriceTemplateGenerator
{
    public function __construct(
        private PriceTemplateDataService $data,
        private CsvTemplateWriter $csv,
        private XlsxTemplateWriter $xlsx,
    ) {}

    public function generate(): void
    {
        $dir = storage_path('app/price-template');

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $header = $this->data->getHeader();
        $rows   = $this->data->getRows();

        $this->csv->write(
            $dir . '/template.csv',
            $header,
            $rows
        );

        $this->xlsx->write(
            $dir . '/template.xlsx',
            $header,
            $this->data->getRows()
        );
    }
}
