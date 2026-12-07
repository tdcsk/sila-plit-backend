<?php

declare(strict_types=1);

namespace App\Domain\Order\Services;

use App\Domain\Catalog\Models\PriceListItem;
use App\Domain\Catalog\Models\Product;
use App\Domain\Order\DTO\CartItemDTO;
use App\Domain\Order\DTO\OrderPreviewDTO;
use App\Domain\Order\DTO\PreviewLineDTO;
use App\Domain\Order\Enums\PreviewLineReason;
use App\Domain\Region\Models\Region;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

final class OrderCalculator
{
    /**
     * @param CartItemDTO[] $items
     */
    public function calculate(Region $region, array $items): OrderPreviewDTO
    {
        Log::info('ORDER_DEBUG calculate:start', [
            'region' => [
                'id' => $region->id,
                'slug' => $region->slug ?? null,
                'current_price_list_id' => $region->current_price_list_id,
            ],
            'raw_items' => array_map(
                static fn (CartItemDTO $item): array => [
                    'product_id' => $item->productId,
                    'unit_id' => $item->unitId,
                    'quantity' => $item->quantity,
                ],
                $items
            ),
        ]);

        $items = $this->normalizeItems($items);

        Log::info('ORDER_DEBUG calculate:normalized', [
            'items' => array_map(
                static fn (CartItemDTO $item): array => [
                    'product_id' => $item->productId,
                    'unit_id' => $item->unitId,
                    'quantity' => $item->quantity,
                ],
                $items
            ),
        ]);

        if ($items === []) {
            return new OrderPreviewDTO([], [], '0.00', false);
        }

        $productIds = array_map(
            static fn (CartItemDTO $item): int => $item->productId,
            $items
        );

        $products = $this->loadProducts($productIds);
        $prices = $this->loadPrices($region, $items);

        Log::info('ORDER_DEBUG calculate:loaded', [
            'product_ids' => $productIds,
            'loaded_product_keys' => $products->keys()->all(),
            'loaded_price_keys' => $prices->keys()->all(),
            'loaded_prices' => $prices
                ->map(static fn (PriceListItem $price): array => [
                    'id' => $price->id,
                    'price_list_id' => $price->price_list_id,
                    'product_id' => $price->product_id,
                    'unit_id' => $price->unit_id,
                    'price' => $price->price,
                    'is_on_request' => $price->is_on_request,
                ])
                ->values()
                ->all(),
        ]);

        $active = [];
        $inactive = [];
        $total = '0.00';
        $hasOnRequest = false;

        foreach ($items as $item) {
            $line = $this->buildLine($item, $products, $prices);

            if ($line->isActive()) {
                $active[] = $line;

                if ($line->subtotal !== null) {
                    $total = bcadd($total, $line->subtotal, 2);
                }

                if ($line->isOnRequest) {
                    $hasOnRequest = true;
                }
            } else {
                $inactive[] = $line;
            }
        }

        return new OrderPreviewDTO(
            active: $active,
            inactive: $inactive,
            total: $total,
            hasOnRequest: $hasOnRequest,
        );
    }

    /**
     * @param CartItemDTO[] $items
     * @return CartItemDTO[]
     */
    private function normalizeItems(array $items): array
    {
        $merged = [];

        foreach ($items as $item) {
            if ($item->quantity <= 0) {
                continue;
            }

            $key = $this->itemKey(
                productId: $item->productId,
                unitId: $item->unitId,
            );

            if (isset($merged[$key])) {
                $merged[$key] = new CartItemDTO(
                    productId: $item->productId,
                    unitId: $item->unitId,
                    quantity: $merged[$key]->quantity + $item->quantity,
                );

                continue;
            }

            $merged[$key] = $item;
        }

        return array_values($merged);
    }

    private function itemKey(int $productId, int $unitId): string
    {
        return $productId . ':' . $unitId;
    }

    /**
     * @param int[] $ids
     * @return Collection<int, Product>
     */
    private function loadProducts(array $ids): Collection
    {
        return Product::query()
            ->with(['brand', 'material', 'media'])
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');
    }

    /**
     * @param CartItemDTO[] $items
     * @return Collection<string, PriceListItem>
     */
    private function loadPrices(Region $region, array $items): Collection
    {
        $priceListId = (int) $region->current_price_list_id;

        $productIds = array_values(array_unique(
            array_map(
                static fn (CartItemDTO $item): int => $item->productId,
                $items
            )
        ));

        $unitIds = array_values(array_unique(
            array_map(
                static fn (CartItemDTO $item): int => $item->unitId,
                $items
            )
        ));

        Log::info('ORDER_DEBUG loadPrices:input', [
            'region_id' => $region->id,
            'price_list_id' => $priceListId,
            'product_ids' => $productIds,
            'unit_ids' => $unitIds,
        ]);

        if ($priceListId <= 0 || $items === []) {
            Log::warning('ORDER_DEBUG loadPrices:empty-context');

            return collect();
        }

        $query = PriceListItem::query()
            ->with('unit')
            ->where('price_list_id', $priceListId)
            ->whereIn('product_id', $productIds)
            ->whereIn('unit_id', $unitIds);

        Log::info('ORDER_DEBUG loadPrices:sql', [
            'sql' => $query->toSql(),
            'bindings' => $query->getBindings(),
        ]);

        $rows = $query->get();

        Log::info('ORDER_DEBUG loadPrices:raw-rows', [
            'count' => $rows->count(),
            'rows' => $rows->map(
                static fn (PriceListItem $price): array => [
                    'id' => $price->id,
                    'price_list_id' => $price->price_list_id,
                    'product_id' => $price->product_id,
                    'unit_id' => $price->unit_id,
                    'price' => $price->price,
                    'is_on_request' => $price->is_on_request,
                ]
            )->all(),
        ]);

        return $rows->keyBy(
            fn (PriceListItem $price): string => $this->itemKey(
                productId: (int) $price->product_id,
                unitId: (int) $price->unit_id,
            )
        );
    }

    /**
     * @param Collection<int, Product>       $products
     * @param Collection<int, PriceListItem> $prices
     */
    private function buildLine(
        CartItemDTO $item,
        Collection $products,
        Collection $prices,
    ): PreviewLineDTO {
        /** @var Product|null $product */
        $product = $products->get($item->productId);

        if (!$product) {
            return new PreviewLineDTO(
                productId: $item->productId,
                unitId: $item->unitId,
                product: null,
                quantity: $item->quantity,
                unitPrice: null,
                subtotal: null,
                isOnRequest: false,
                reason: PreviewLineReason::NOT_FOUND,
            );
        }

        if (!$product->is_active) {
            return new PreviewLineDTO(
                productId: $product->id,
                unitId: $item->unitId,
                product: $product,
                quantity: $item->quantity,
                unitPrice: null,
                subtotal: null,
                isOnRequest: false,
                reason: PreviewLineReason::INACTIVE,
            );
        }

        if (!$product->in_stock) {
            return new PreviewLineDTO(
                productId: $product->id,
                unitId: $item->unitId,
                product: $product,
                quantity: $item->quantity,
                unitPrice: null,
                subtotal: null,
                isOnRequest: false,
                reason: PreviewLineReason::OUT_OF_STOCK,
            );
        }

        $key = $this->itemKey(
            productId: (int) $product->id,
            unitId: (int) $item->unitId,
        );

        Log::info('ORDER_DEBUG buildLine:price-lookup', [
            'product_id' => $product->id,
            'requested_unit_id' => $item->unitId,
            'lookup_key' => $key,
            'available_keys' => $prices->keys()->all(),
            'has_key' => $prices->has($key),
        ]);

        /** @var PriceListItem|null $price */
        $price = $prices->get($key);

        Log::info('ORDER_DEBUG buildLine:price-result', [
            'found' => $price !== null,
            'price' => $price === null ? null : [
                'id' => $price->id,
                'price_list_id' => $price->price_list_id,
                'product_id' => $price->product_id,
                'unit_id' => $price->unit_id,
                'price' => $price->price,
            ],
        ]);

        if (!$price) {
            return new PreviewLineDTO(
                productId: $product->id,
                unitId: $item->unitId,
                product: $product,
                quantity: $item->quantity,
                unitPrice: null,
                subtotal: null,
                isOnRequest: false,
                reason: PreviewLineReason::NO_PRICE,
            );
        }

        $isOnRequest = (bool) $price->is_on_request;
        $unitPrice   = $price->price !== null ? (string) $price->price : null;

        $subtotal = (!$isOnRequest && $unitPrice !== null)
            ? bcmul($unitPrice, (string) $item->quantity, 2)
            : null;

        if ($unitPrice === null && !$isOnRequest) {
            return new PreviewLineDTO(
                productId: $product->id,
                unitId: $item->unitId,
                product: $product,
                quantity: $item->quantity,
                unitPrice: null,
                subtotal: null,
                isOnRequest: false,
                reason: PreviewLineReason::NO_PRICE,
            );
        }

        return new PreviewLineDTO(
            productId: $product->id,
            unitId: $item->unitId,
            product: $product,
            quantity: $item->quantity,
            unitPrice: $unitPrice,
            subtotal: $subtotal,
            isOnRequest: $isOnRequest,
            priceListItem: $price,
            reason: null,
        );
    }
}
