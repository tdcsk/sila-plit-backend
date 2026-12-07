<?php

declare(strict_types=1);

namespace App\Infrastructure\PriceImport;

use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;

final class XlsxPriceReader implements PriceReaderInterface
{
    private string $path;

    public function __construct(string $path)
    {
        if (!is_file($path)) {
            throw new \RuntimeException("XLSX file not found: {$path}");
        }

        $this->path = $path;
    }

    public function getHeader(): array
    {
        $reader = ReaderEntityFactory::createXLSXReader();
        $reader->open($this->path);

        try {
            foreach ($reader->getSheetIterator() as $sheet) {

                foreach ($sheet->getRowIterator() as $row) {
                    return $this->normalizeRow($row->toArray());
                }

                break;
            }

        } finally {
            $reader->close();
        }

        return [];
    }

    public function getRows(): iterable
    {
        $reader = ReaderEntityFactory::createXLSXReader();
        $reader->open($this->path);

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                $skipFirst = true;

                foreach ($sheet->getRowIterator() as $row) {
                    if ($skipFirst) {
                        $skipFirst = false;
                        continue;
                    }

                    $data = $this->normalizeRow($row->toArray());

                    if ($this->isEmptyRow($data)) {
                        continue;
                    }

                    yield $data;
                }

                break;
            }
        } finally {
            $reader->close();
        }
    }

    private function normalizeRow(array $row): array
    {
        return array_map(
            fn ($value) => is_string($value)
                ? trim($value)
                : (string) $value,
            $row
        );
    }

    private function isEmptyRow(array $row): bool
    {
        foreach ($row as $cell) {
            if ($cell !== '' && $cell !== null) {
                return false;
            }
        }

        return true;
    }
}
