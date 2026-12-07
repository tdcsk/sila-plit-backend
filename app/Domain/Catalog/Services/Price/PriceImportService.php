<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Price;

use App\Domain\Catalog\Enums\PriceListStatus;
use App\Domain\Catalog\Models\PriceList;
use App\Domain\Catalog\Models\PriceListItem;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\Unit;
use App\Infrastructure\PriceImport\PriceReaderFactory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

final class PriceImportService
{
    private const LOG_CHANNEL = 'price-import';

    public function __construct(
        private readonly PriceReaderFactory $factory
    ) {}

    public function import(int $priceListId): void
    {
        $priceList = PriceList::findOrFail($priceListId);
        $path = $priceList->file_path;

        if (!is_file($path)) {
            $priceList->markFailed("File not found: {$path}");

            Log::channel(self::LOG_CHANNEL)->warning('Price import: file not found', [
                'price_list_id' => $priceListId,
                'path' => $path,
            ]);

            return;
        }

        Cache::lock("price_import_{$priceListId}", 600)->block(5, function () use ($priceList, $path, $priceListId): void {
            $checksum = md5_file($path) ?: null;

            if ($checksum === null) {
                $priceList->markFailed('Cannot read file checksum');

                Log::channel(self::LOG_CHANNEL)->error('Price import: cannot read checksum', [
                    'price_list_id' => $priceListId,
                    'path' => $path,
                ]);

                return;
            }

            $alreadyImported = PriceList::query()
                ->where('checksum', $checksum)
                ->where('status', PriceListStatus::ACTIVE)
                ->where('id', '!=', $priceList->id)
                ->exists();

            if ($alreadyImported) {
                $priceList->markFailed('File already imported');

                Log::channel(self::LOG_CHANNEL)->info('Price import: file already imported', [
                    'price_list_id' => $priceListId,
                    'checksum' => $checksum,
                ]);

                return;
            }

            $priceList->markProcessing();
            $priceList->update([
                'checksum' => $checksum,
                'processed_rows' => 0,
                'imported_items' => 0,
            ]);

            $processedRows = 0;
            $importedItems = 0;

            try {
                PriceListItem::where('price_list_id', $priceList->id)->delete();

                $reader = $this->factory->make($path);
                $header = $reader->getHeader();

                if (count($header) < 3) {
                    throw new \RuntimeException('Invalid template structure');
                }

                $unitMap = $this->buildUnitMap($header);

                if ($unitMap === []) {
                    throw new \RuntimeException('No matching units found in header');
                }

                $productMap = Product::pluck('id', 'sku')->toArray();

                $chunkSize = 2000;
                $buffer = [];

                foreach ($reader->getRows() as $row) {
                    if (!$row || trim((string)($row[1] ?? '')) === '') {
                        continue;
                    }

                    $processedRows++;

                    $productSku = trim((string)$row[1]);

                    if (!isset($productMap[$productSku])) {
                        continue;
                    }

                    $productId = $productMap[$productSku];

                    foreach ($unitMap as $unitId => $colIndex) {
                        $valueRaw = trim((string)($row[$colIndex] ?? ''));

                        $isOnRequest = $valueRaw === '#';

                        $price = $isOnRequest
                            ? null
                            : (empty($valueRaw) ? null : $this->normalizeDecimal($valueRaw));

                        $buffer[] = [
                            'price_list_id' => $priceList->id,
                            'product_id' => $productId,
                            'unit_id' => $unitId,
                            'price' => $price,
                            'is_on_request' => $isOnRequest,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        $importedItems++;

                        if (count($buffer) >= $chunkSize) {
                            $this->flush($buffer);
                            $buffer = [];
                        }
                    }

                    if ($processedRows % 1000 === 0) {
                        $priceList->update([
                            'processed_rows' => $processedRows,
                            'imported_items' => $importedItems,
                        ]);
                    }
                }

                if ($buffer !== []) {
                    $this->flush($buffer);
                }

                $priceList->update([
                    'processed_rows' => $processedRows,
                    'imported_items' => $importedItems,
                ]);

                $priceList->markActive();

                Log::channel(self::LOG_CHANNEL)->info('Price import: completed', [
                    'price_list_id' => $priceListId,
                    'checksum' => $checksum,
                    'processed_rows' => $processedRows,
                    'imported_items' => $importedItems,
                ]);
            } catch (Throwable $e) {
                PriceListItem::where('price_list_id', $priceList->id)->delete();
                $priceList->markFailed($e->getMessage());

                Log::channel(self::LOG_CHANNEL)->error('Price import: failed', [
                    'price_list_id' => $priceListId,
                    'path' => $path,
                    'checksum' => $checksum,
                    'processed_rows' => $processedRows,
                    'imported_items' => $importedItems,
                    'exception' => get_class($e),
                    'message' => $e->getMessage(),
                ]);

                report($e);
            }
        });
    }

    private function buildUnitMap(array $header): array
    {
        $units = Unit::pluck('id', 'title')->toArray();
        $map = [];

        foreach ($header as $index => $column) {
            $column = trim((string)$column);

            if (isset($units[$column])) {
                $map[$units[$column]] = $index;
            }
        }

        return $map;
    }

    private function normalizeDecimal(string $value): string
    {
        $value = str_replace(',', '.', $value);
        $value = str_replace(' ', '', $value);

        if (!is_numeric($value)) {
            throw new \RuntimeException("Invalid price value: {$value}");
        }

        return number_format((float)$value, 2, '.', '');
    }

    private function flush(array $rows): void
    {
        PriceListItem::upsert(
            $rows,
            ['price_list_id', 'product_id', 'unit_id'],
            ['price', 'is_on_request', 'updated_at']
        );
    }
}
