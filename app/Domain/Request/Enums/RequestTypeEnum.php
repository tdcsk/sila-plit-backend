<?php

declare(strict_types=1);

namespace App\Domain\Request\Enums;

use App\Domain\Catalog\Models\Product;

enum RequestTypeEnum: string
{
    case BASE = 'base';
    case DELIVERY = 'delivery';
    case ORDER_ONE_CLICK = 'order_one_click';

    /**
     * Правила валидации для meta.
     *
     * @return array<string, array<int, mixed>>
     */
    public function metaRules(): array
    {
        return match ($this) {
            self::BASE => [
                'meta.message' => ['required', 'string', 'max:2000'],
            ],

            self::DELIVERY => [
                'meta.address' => ['required', 'string', 'max:255'],
                'meta.time'    => ['required', 'string', 'max:100'],
            ],

            self::ORDER_ONE_CLICK => [
                'meta.product_id' => [
                    'required',
                    'integer',
                    'exists:products,id',
                ],
                'meta.message' => ['nullable', 'string', 'max:2000'],
            ],
        };
    }

    /**
     * Человекочитаемое название типа.
     */
    public function label(): string
    {
        return __('enums.requests.types.' . $this->value);
    }

    /**
     * Названия полей meta.
     *
     * @return array<string,string>
     */
    public function metaFieldLabels(): array
    {
        return match ($this) {
            self::BASE => [
                'message' => __('enums.requests.meta.message'),
            ],

            self::DELIVERY => [
                'address' => __('enums.requests.meta.address'),
                'time'    => __('enums.requests.meta.time'),
            ],

            self::ORDER_ONE_CLICK => [
                'product_id' => __('enums.requests.meta.product_id'),
                'message'    => __('enums.requests.meta.message'),
            ],
        };
    }

    /**
     * Отформатировать meta для админки.
     *
     * @param array<string,mixed> $meta
     * @return array<string,string>
     */
    public function formatMeta(array $meta): array
    {
        $result = [];

        foreach ($this->metaFieldLabels() as $key => $label) {
            $value = $meta[$key] ?? null;

            if ($this === self::ORDER_ONE_CLICK && $key === 'product_id' && $value) {
                $product = Product::query()
                    ->with('subcategories')
                    ->find($value);

                if ($product) {
                    $subcategory = $product->subcategories->first();

                    $url = $subcategory
                        ? route('platform.catalog.products.view', [
                            'subcategory' => $subcategory->id,
                            'product'     => $product->id,
                        ])
                        : null;

                    $formatted = "{$product->h1} (SKU: {$product->sku})";

                    if ($url) {
                        $formatted .= "\n<a href=\"{$url}\">🔗 Открыть в админке</a>";
                    }

                    $result[$label] = $formatted;
                    continue;
                }

                $result[$label] = '—';
                continue;
            }

            $result[$label] = $value !== null && $value !== ''
                ? (string) $value
                : '—';
        }

        return $result;
    }
}
