<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Requests\Product;

use App\Domain\Catalog\DTO\DimensionFilterDTO;
use App\Domain\Catalog\DTO\ProductFilterDTO;
use Illuminate\Foundation\Http\FormRequest;

final class ProductListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'price_min' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'price_max' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:price_min',
            ],
            'brands' => [
                'nullable',
                'array',
            ],
            'brands.*' => [
                'string',
                'distinct',
            ],
            'materials' => [
                'nullable',
                'array',
            ],
            'materials.*' => [
                'string',
                'distinct',
            ],
            'sort' => [
                'nullable',
                'in:alphabet_asc,alphabet_desc',
            ],
            'page' => [
                'nullable',
                'integer',
                'min:1',
            ],
            'in_stock' => [
                'nullable',
                'boolean',
            ],
            'per_page' => [
                'nullable',
                'integer',
                'min:1',
                'max:100',
            ],

            'length' => ['nullable', 'array'],
            'length.from' => ['nullable', 'numeric', 'min:0'],
            'length.to'   => ['nullable', 'numeric', 'min:0'],
            'length.unit' => ['nullable', 'string', 'exists:units,slug'],

            'width' => ['nullable', 'array'],
            'width.from' => ['nullable', 'numeric', 'min:0'],
            'width.to'   => ['nullable', 'numeric', 'min:0'],
            'width.unit' => ['nullable', 'string', 'exists:units,slug'],

            'depth' => ['nullable', 'array'],
            'depth.from' => ['nullable', 'numeric', 'min:0'],
            'depth.to'   => ['nullable', 'numeric', 'min:0'],
            'depth.unit' => ['nullable', 'string', 'exists:units,slug'],
        ];
    }

    public function withValidator($validator): void
    {
        foreach (['length', 'width', 'depth'] as $axis) {
            $validator->sometimes(
                "{$axis}.to",
                "gte:{$axis}.from",
                fn ($input) => isset($input[$axis]['from'])
                            && isset($input[$axis]['to'])
            );
        }
    }

    public function messages(): array
    {
        return [
            'price_min.numeric' => __('validation.catalog.product.price_min.numeric'),
            'price_min.min'     => __('validation.catalog.product.price_min.min'),

            'price_max.numeric' => __('validation.catalog.product.price_max.numeric'),
            'price_max.min'     => __('validation.catalog.product.price_max.min'),
            'price_max.gte'     => __('validation.catalog.product.price_max.gte'),

            'brands.array'      => __('validation.catalog.product.brands.array'),
            'brands.*.string'   => __('validation.catalog.product.brands.string'),
            'brands.*.distinct' => __('validation.catalog.product.brands.distinct'),

            'materials.array'      => __('validation.catalog.product.materials.array'),
            'materials.*.string'   => __('validation.catalog.product.materials.string'),
            'materials.*.distinct' => __('validation.catalog.product.materials.distinct'),

            'sort.in' => __('validation.catalog.product.sort.in'),

            'in_stock.boolean' => __('validation.catalog.product.in_stock.boolean'),

            'page.integer' => __('validation.catalog.product.page.integer'),
            'page.min'     => __('validation.catalog.product.page.min'),

            'per_page.integer' => __('validation.catalog.product.per_page.integer'),
            'per_page.min'     => __('validation.catalog.product.per_page.min'),
            'per_page.max'     => __('validation.catalog.product.per_page.max'),

            'length.from.numeric' => __('validation.catalog.product.length.from.numeric'),
            'length.from.min'     => __('validation.catalog.product.length.from.min'),
            'length.to.numeric'   => __('validation.catalog.product.length.to.numeric'),
            'length.to.min'       => __('validation.catalog.product.length.to.min'),
            'length.to.gte'       => __('validation.catalog.product.length.to.gte'),
            'length.unit.exists'  => __('validation.catalog.product.length.unit.exists'),
        ];
    }

    public function attributes(): array
    {
        return [
            'price_min' => __('validation.catalog.product.attributes.price_min'),
            'price_max' => __('validation.catalog.product.attributes.price_max'),
            'brands'    => __('validation.catalog.product.attributes.brands'),
            'materials' => __('validation.catalog.product.attributes.materials'),
            'sort'      => __('validation.catalog.product.attributes.sort'),
            'page'      => __('validation.catalog.product.attributes.page'),
            'per_page'  => __('validation.catalog.product.attributes.per_page'),
            'in_stock'  => __('validation.catalog.product.attributes.in_stock'),
            'length.from' => __('validation.catalog.product.attributes.length_from'),
            'length.to'   => __('validation.catalog.product.attributes.length_to'),
            'length.unit' => __('validation.catalog.product.attributes.length_unit'),
            'width.from' => __('validation.catalog.product.attributes.width_from'),
            'width.to'   => __('validation.catalog.product.attributes.width_to'),
            'width.unit' => __('validation.catalog.product.attributes.width_unit'),
            'depth.from' => __('validation.catalog.product.attributes.depth_from'),
            'depth.to'   => __('validation.catalog.product.attributes.depth_to'),
            'depth.unit' => __('validation.catalog.product.attributes.depth_unit'),
        ];
    }

    public function toDTO(): ProductFilterDTO
    {
        $data = $this->validated();

        return new ProductFilterDTO(
            priceMin: isset($data['price_min'])
                ? (float) $data['price_min']
                : null,
            priceMax: isset($data['price_max'])
                ? (float) $data['price_max']
                : null,
            brandSlugs: $data['brands'] ?? [],
            materialSlugs: $data['materials'] ?? [],
            sort: $data['sort'] ?? null,
            page: isset($data['page'])
                ? (int) $data['page']
                : 1,
            perPage: isset($data['per_page'])
                ? (int) $data['per_page']
                : 20,
            inStockFirst: isset($data['in_stock']) ? (bool) $data['in_stock'] : true,
            length: $this->buildDimension($data['length'] ?? null),
            width:  $this->buildDimension($data['width']  ?? null),
            depth:  $this->buildDimension($data['depth']  ?? null),
        );
    }

    private function buildDimension(?array $raw): ?DimensionFilterDTO
    {
        if (!$raw) {
            return null;
        }

        $dto = new DimensionFilterDTO(
            from: isset($raw['from']) ? (float) $raw['from'] : null,
            to:   isset($raw['to'])   ? (float) $raw['to']   : null,
            unitSlug: $raw['unit'] ?? null,
        );

        return $dto->isEmpty() ? null : $dto;
    }
}
