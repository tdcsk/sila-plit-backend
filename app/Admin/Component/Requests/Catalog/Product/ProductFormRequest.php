<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Catalog\Product;

use App\Admin\Support\Validation\SlugRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ProductFormRequest extends FormRequest
{
    use SlugRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = (int) ($this->input('product.id') ?? 0);

        return [
            'product.id' => ['nullable', 'integer', 'min:1'],

            'product.subcategory_id' => [
                'required',
                'integer',
                Rule::exists('subcategories', 'id'),
            ],

            'product.h1' => ['required', 'string', 'max:255'],

            'product.slug' => $this->slugRules(
                table: 'products',
                ignoreId: $productId,
            ),

            'product.sku' => ['nullable', 'string', 'max:255',
                Rule::unique('products', 'sku')->ignore($productId),
            ],

            'product.seo_title' => ['nullable', 'string', 'max:255'],
            'product.seo_description' => ['nullable', 'string'],

            'product.description' => ['nullable', 'string'],

            'product.sort_order' => ['nullable', 'integer'],
            'product.sale_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'product.is_active' => ['nullable', 'boolean'],
            'product.in_stock' => ['nullable', 'boolean'],

            'product.brand_id' => [
                'nullable',
                Rule::exists('brands', 'id')->where('is_active', true),
            ],

            'product.material_id' => [
                'nullable',
                Rule::exists('materials', 'id')->where('is_active', true),
            ],

            'product.dimensions' => ['nullable', 'array'],

            'product.dimensions.length_from' => ['nullable', 'numeric', 'min:0'],
            'product.dimensions.length_to'   => ['nullable', 'numeric', 'min:0', 'gte:product.dimensions.length_from'],
            'product.dimensions.length_unit_id' => [
                'nullable', 'integer',
                Rule::exists('units', 'id')->where('is_active', true),
            ],

            'product.dimensions.width_from' => ['nullable', 'numeric', 'min:0'],
            'product.dimensions.width_to'   => ['nullable', 'numeric', 'min:0', 'gte:product.dimensions.width_from'],
            'product.dimensions.width_unit_id' => [
                'nullable', 'integer',
                Rule::exists('units', 'id')->where('is_active', true),
            ],

            'product.dimensions.depth_from' => ['nullable', 'numeric', 'min:0'],
            'product.dimensions.depth_to'   => ['nullable', 'numeric', 'min:0', 'gte:product.dimensions.depth_from'],
            'product.dimensions.depth_unit_id' => [
                'nullable', 'integer',
                Rule::exists('units', 'id')->where('is_active', true),
            ],

            'product.meta' => ['nullable', 'array'],

            'product.meta.*.key' => ['required', 'string', 'max:255'],
            'product.meta.*.value' => ['required', 'string', 'max:255'],
            'product.meta.*.is_full' => ['nullable', 'boolean'],
            'product.meta.*.sort_order' => ['nullable', 'integer'],

            'product.related_ids'   => ['nullable', 'array', 'max:20'],
            'product.related_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('products', 'id'),
                Rule::notIn([$productId]),
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $product = $this->input('product', []);

        if (!is_array(data_get($product, 'meta'))) {
            $product['meta'] = [];
        }

        $dim = $product['dimensions'] ?? null;

        if (is_array($dim)) {
            $keys = [
                'length_from', 'length_to', 'length_unit_id',
                'width_from',  'width_to',  'width_unit_id',
                'depth_from',  'depth_to',  'depth_unit_id',
            ];

            foreach ($keys as $key) {
                if (isset($dim[$key]) && $dim[$key] === '') {
                    $dim[$key] = null;
                }
            }

            $product['dimensions'] = $dim;
        }

        $this->merge(['product' => $product]);
    }

    public function messages(): array
    {
        return array_merge([
            'product.sku.unique' =>
                __('platform.catalog.products.validation.sku.unique'),
            'product.h1.required' =>
                __('platform.catalog.products.validation.h1.required'),
            'product.h1.max' =>
                __('platform.catalog.products.validation.h1.max'),
            'product.sale_percent.max' =>
                __('platform.catalog.products.validation.sale_percent.max'),
            'product.sale_percent.min' =>
                __('platform.catalog.products.validation.sale_percent.min'),
            'product.brand_id.exists' =>
                __('platform.catalog.products.validation.brand_id.exists'),
            'product.material_id.exists' =>
                __('platform.catalog.products.validation.material_id.exists'),

            'product.dimensions.length_to.gte' =>
                __('platform.catalog.products.validation.dimensions.length_to_gte'),
            'product.dimensions.width_to.gte' =>
                __('platform.catalog.products.validation.dimensions.width_to_gte'),
            'product.dimensions.depth_to.gte' =>
                __('platform.catalog.products.validation.dimensions.depth_to_gte'),
        ], $this->slugMessages('product.slug'));
    }
}
