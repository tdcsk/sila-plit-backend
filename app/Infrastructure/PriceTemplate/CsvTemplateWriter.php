<?php

declare(strict_types=1);

namespace App\Infrastructure\PriceTemplate;

final class CsvTemplateWriter
{
    public function write(string $path, array $header, iterable $rows): void
    {
        $handle = fopen($path, 'w');

        fputcsv($handle, $header, ';');

        foreach ($rows as $row) {
            fputcsv($handle, $row, ';');
        }

        fclose($handle);
    }
}
