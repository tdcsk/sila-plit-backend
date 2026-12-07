<?php

declare(strict_types=1);

namespace App\Infrastructure\PriceImport;

final class CsvPriceReader implements PriceReaderInterface
{
    private string $path;
    private string $delimiter;

    public function __construct(string $path, string $delimiter = ';')
    {
        if (!is_file($path)) {
            throw new \RuntimeException("CSV file not found: {$path}");
        }

        $this->path = $path;
        $this->delimiter = $delimiter;
    }

    public function getHeader(): array
    {
        $handle = fopen($this->path, 'r');

        if ($handle === false) {
            throw new \RuntimeException("Cannot open CSV: {$this->path}");
        }

        try {
            $header = fgetcsv($handle, 0, $this->delimiter);

            return $header ?: [];
        } finally {
            fclose($handle);
        }
    }

    public function getRows(): iterable
    {
        $handle = fopen($this->path, 'r');

        if ($handle === false) {
            throw new \RuntimeException("Cannot open CSV: {$this->path}");
        }

        try {
            fgetcsv($handle, 0, $this->delimiter);

            while (($row = fgetcsv($handle, 0, $this->delimiter)) !== false) {
                $row = array_map(
                    fn ($value) => trim((string) $value),
                    $row
                );

                if ($this->isEmptyRow($row)) {
                    continue;
                }

                yield $row;
            }
        } finally {
            fclose($handle);
        }
    }

    private function isEmptyRow(array $row): bool
    {
        foreach ($row as $cell) {
            if ($cell !== '') {
                return false;
            }
        }

        return true;
    }
}
