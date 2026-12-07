<?php

declare(strict_types=1);

namespace App\Infrastructure\PriceImport;

interface PriceReaderInterface
{
    /**
     * @return array<int,string>
     */
    public function getHeader(): array;

    /**
     * @return iterable<array<int,string>>
     */
    public function getRows(): iterable;
}
