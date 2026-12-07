<?php

declare(strict_types=1);

namespace App\Infrastructure\PriceImport;

final class PriceReaderFactory
{
    public function make(string $path): PriceReaderInterface
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'csv'  => new CsvPriceReader($path),
            'xlsx' => new XlsxPriceReader($path),
            default => throw new \RuntimeException('Unsupported file format'),
        };
    }
}
