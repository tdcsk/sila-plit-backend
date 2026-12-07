<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Catalog\Sale;

use Illuminate\Foundation\Http\FormRequest;

final class AddSaleProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_ids' => [
                'required',
                'array',
                'min:1',
                'max:15',
            ],

            'product_ids.*' => [
                'integer',
                'exists:products,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'product_ids.required' =>
                __('platform.catalog.sale.validation.products.required'),

            'product_ids.array' =>
                __('platform.catalog.sale.validation.products.array'),

            'product_ids.min' =>
                __('platform.catalog.sale.validation.products.min'),

            'product_ids.max' =>
                __('platform.catalog.sale.validation.products.max'),

            'product_ids.*.integer' =>
                __('platform.catalog.sale.validation.products.integer'),

            'product_ids.*.exists' =>
                __('platform.catalog.sale.validation.products.exists'),
        ];
    }
}
