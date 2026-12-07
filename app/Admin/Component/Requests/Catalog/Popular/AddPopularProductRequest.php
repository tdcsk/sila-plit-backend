<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Catalog\Popular;

use Illuminate\Foundation\Http\FormRequest;

final class AddPopularProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')
            ?->hasAccess('platform.catalog.popular.edit') ?? false;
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
                __('platform.catalog.popular.validation.products.required'),

            'product_ids.array' =>
                __('platform.catalog.popular.validation.products.array'),

            'product_ids.min' =>
                __('platform.catalog.popular.validation.products.min'),

            'product_ids.max' =>
                __('platform.catalog.popular.validation.products.max'),

            'product_ids.*.integer' =>
                __('platform.catalog.popular.validation.products.integer'),

            'product_ids.*.exists' =>
                __('platform.catalog.popular.validation.products.exists'),
        ];
    }
}
