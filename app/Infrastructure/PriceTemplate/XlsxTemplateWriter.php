<?php

declare(strict_types=1);

namespace App\Infrastructure\PriceTemplate;

use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Box\Spout\Common\Entity\Row;

final class XlsxTemplateWriter
{
    public function write(string $path, array $header, iterable $rows): void
    {
        $writer = WriterEntityFactory::createXLSXWriter();
        $writer->openToFile($path);

        $writer->addRow(WriterEntityFactory::createRowFromArray($header));

        foreach ($rows as $row) {
            $writer->addRow(
                WriterEntityFactory::createRowFromArray($row)
            );
        }

        $writer->close();
    }
}
