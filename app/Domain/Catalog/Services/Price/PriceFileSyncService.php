<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Price;

use App\Domain\Catalog\Models\PriceList;
use App\Domain\Catalog\Models\Unit;
use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Box\Spout\Common\Entity\Row;

final class PriceFileSyncService
{
    public function sync(PriceList $priceList): void
    {
        $extension = strtolower(
            pathinfo($priceList->file_path, PATHINFO_EXTENSION)
        );

        match ($extension) {
            'xlsx' => $this->syncXlsx($priceList),
            'csv'  => $this->syncCsv($priceList),
            default => throw new \RuntimeException('Unsupported file format'),
        };
    }

    private function syncXlsx(PriceList $priceList): void
    {
        $priceList->load([
            'items.product',
            'items.unit',
        ]);

        $writer = WriterEntityFactory::createXLSXWriter();
        $writer->openToFile($priceList->file_path);

        try {
            $units = Unit::query()
                ->orderBy('sort_order')
                ->get();

            $header = ['h1', 'sku'];

            foreach ($units as $unit) {
                $header[] = $unit->title;
            }

            $writer->addRow(
                WriterEntityFactory::createRowFromArray($header)
            );

            $grouped = $priceList->items->groupBy('product_id');

            foreach ($grouped as $productItems) {
                $product = $productItems->first()->product;

                if (!$product) {
                    continue;
                }

                $row = [
                    $product->h1,
                    $product->sku,
                ];

                foreach ($units as $unit) {
                    $item = $productItems
                        ->firstWhere('unit_id', $unit->id);

                    if (!$item) {
                        $row[] = '';
                        continue;
                    }

                    $row[] = $item->is_on_request
                        ? '#'
                        : ($item->price ?? '');
                }

                $writer->addRow(
                    WriterEntityFactory::createRowFromArray($row)
                );
            }
        } finally {
            $writer->close();
        }
    }

    private function syncCsv(PriceList $priceList): void
    {
        $priceList->load([
            'items.product',
            'items.unit',
        ]);

        $writer = WriterEntityFactory::createCSVWriter();
        $writer->setFieldDelimiter(';');
        $writer->openToFile($priceList->file_path);

        try {
            $units = Unit::query()
                ->orderBy('sort_order')
                ->get();

            $header = ['h1', 'sku'];

            foreach ($units as $unit) {
                $header[] = $unit->title;
            }

            $writer->addRow(
                WriterEntityFactory::createRowFromArray($header)
            );

            $grouped = $priceList->items->groupBy('product_id');

            foreach ($grouped as $productItems) {
                $product = $productItems->first()->product;

                if (!$product) {
                    continue;
                }

                $row = [
                    $product->h1,
                    $product->sku,
                ];

                foreach ($units as $unit) {
                    $item = $productItems
                        ->firstWhere('unit_id', $unit->id);

                    if (!$item) {
                        $row[] = '';
                        continue;
                    }

                    $row[] = $item->is_on_request
                        ? '#'
                        : ($item->price ?? '');
                }

                $writer->addRow(
                    WriterEntityFactory::createRowFromArray($row)
                );
            }
        } finally {
            $writer->close();
        }
    }
}
