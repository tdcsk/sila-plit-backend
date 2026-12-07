<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Services\Price;

use App\Domain\Catalog\Models\PriceList;
use App\Domain\Catalog\Models\PriceListItem;
use Illuminate\Support\Facades\DB;

final class PriceListUpdateService
{
    public function __construct(
        private readonly PriceFileSyncService $syncService,
    ) {}

    public function update(PriceList $priceList, array $rows): void
    {
        DB::transaction(function () use ($priceList, $rows) {
            foreach ($rows as $row) {
                $item = PriceListItem::query()
                    ->where('id', $row['id'])
                    ->where('price_list_id', $priceList->id)
                    ->firstOrFail();

                $rawPrice = $row['price'] ?? null;
                $isOnRequest = (bool)($row['is_on_request'] ?? false);

                $item->update([
                    'price' => $isOnRequest
                        ? null
                        : $this->normalizeDecimal($rawPrice),
                    'is_on_request' => $isOnRequest,
                ]);
            }
        });

        $this->syncService->sync($priceList);
    }

    private function normalizeDecimal(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $value = str_replace(',', '.', $value);
        $value = str_replace(' ', '', $value);

        if (!is_numeric($value)) {
            throw new \RuntimeException("Invalid price value: {$value}");
        }

        return number_format((float)$value, 2, '.', '');
    }
}
