<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Catalog\Brand;

use App\Admin\Support\Validation\SlugRules;
use Illuminate\Foundation\Http\FormRequest;

final class BrandFormRequest extends FormRequest
{
    use SlugRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $brandId = (int) ($this->input('brand.id') ?? 0);

        return [
            'brand.id' => ['nullable', 'integer', 'min:1'],

            'brand.title' => [
                'required',
                'string',
                'max:255',
            ],

            'brand.slug' => $this->slugRules(
                table: 'brands',
                ignoreId: $brandId,
            ),

            'brand.sort_order' => [
                'nullable',
                'integer',
            ],

            'brand.is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return array_merge([
            'brand.title.required' =>
                __('platform.catalog.brands.validation.title.required'),

            'brand.title.max' =>
                __('platform.catalog.brands.validation.title.max'),

            'brand.sort_order.integer' =>
                __('platform.catalog.brands.validation.sort_order.integer'),

        ], $this->slugMessages('brand.slug'));
    }
}
