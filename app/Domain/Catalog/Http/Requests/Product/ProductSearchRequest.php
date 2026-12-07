<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

final class ProductSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'query' => ['required', 'string', 'min:2', 'max:255'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'query.required' => __('validation.catalog.search.validation.query.required'),
            'query.string'   => __('validation.catalog.search.validation.query.string'),
            'query.min'      => __('validation.catalog.search.validation.query.min'),
            'query.max'      => __('validation.catalog.search.validation.query.max'),

            'limit.integer'  => __('validation.catalog.search.validation.limit.integer'),
            'limit.min'      => __('validation.catalog.search.validation.limit.min'),
            'limit.max'      => __('validation.catalog.search.validation.limit.max'),
        ];
    }
}
