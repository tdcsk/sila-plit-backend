<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Catalog\PriceList;

use Illuminate\Foundation\Http\FormRequest;

final class PriceListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAccess('platform.catalog.price-lists.edit');
    }

    public function rules(): array
    {
        return [
            'rows' => ['required', 'array'],

            'rows.*.id' => [
                'required',
                'integer',
                'exists:price_list_items,id',
            ],

            'rows.*.price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'rows.*.is_on_request' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $rows = $this->input('rows', []);

        foreach ($rows as &$row) {
            $row['is_on_request'] =
                filter_var(
                    $row['is_on_request'] ?? false,
                    FILTER_VALIDATE_BOOLEAN
                );

            if ($row['is_on_request'] === true) {
                $row['price'] = null;
            }
        }

        $this->merge([
            'rows' => $rows,
        ]);
    }

    public function messages(): array
    {
        return [
            'rows.required' =>
                __('platform.catalog.price_lists.validation.rows.required'),

            'rows.array' =>
                __('platform.catalog.price_lists.validation.rows.array'),

            'rows.*.id.required' =>
                __('platform.catalog.price_lists.validation.rows.id.required'),

            'rows.*.id.exists' =>
                __('platform.catalog.price_lists.validation.rows.id.exists'),

            'rows.*.price.numeric' =>
                __('platform.catalog.price_lists.validation.rows.price.numeric'),

            'rows.*.price.min' =>
                __('platform.catalog.price_lists.validation.rows.price.min'),
        ];
    }
}
