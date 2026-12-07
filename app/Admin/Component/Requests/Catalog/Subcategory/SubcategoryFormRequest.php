<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Catalog\Subcategory;

use App\Admin\Support\Validation\SlugRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class SubcategoryFormRequest extends FormRequest
{
    use SlugRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $subcategoryId = (int) ($this->input('subcategory.id') ?? 0);

        return [
            'subcategory.id' => ['nullable', 'integer', 'min:1'],
            'subcategory.category_id' => ['nullable', 'integer', 'min:1'],

            'subcategory.h1' => [
                'required',
                'string',
                'max:255',
            ],

            'subcategory.slug' => $this->slugRules(
                table: 'subcategories',
                ignoreId: $subcategoryId,
            ),

            'subcategory.seo_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'subcategory.seo_description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'subcategory.helper_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'subcategory.helper_description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'subcategory.helper_list' => [
                'nullable',
                'array',
            ],

            'subcategory.helper_list.*.title' => [
                'required_with:subcategory.helper_list',
                'string',
                'max:255',
            ],

            'subcategory.helper_list.*.description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'subcategory.sort_order' => [
                'nullable',
                'integer',
            ],

            'subcategory.is_active' => [
                'nullable',
            ],

            'subcategory.preview_attachment_id' => [
                'nullable',
                'integer',
                Rule::exists('attachments', 'id'),
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $preview = data_get($this->input('subcategory'), 'preview');

        if (is_array($preview)) {
            $this->merge([
                'subcategory' => array_merge(
                    $this->input('subcategory', []),
                    [
                        'preview_attachment_id' => $preview[0] ?? null,
                    ]
                ),
            ]);
        }
    }

    public function messages(): array
    {
        return array_merge([
            'subcategory.h1.required' =>
                __('platform.catalog.subcategories.validation.h1.required'),

            'subcategory.h1.max' =>
                __('platform.catalog.subcategories.validation.h1.max'),

            'subcategory.seo_title.max' =>
                __('platform.catalog.subcategories.validation.seo_title.max'),

            'subcategory.seo_description.max' =>
                __('platform.catalog.subcategories.validation.seo_description.max'),

            'subcategory.sort_order.integer' =>
                __('platform.catalog.subcategories.validation.sort_order.integer'),

            'subcategory.helper_title.max' =>
                __('platform.catalog.subcategories.validation.helper_title.max'),

            'subcategory.helper_description.max' =>
                __('platform.catalog.subcategories.validation.helper_description.max'),

            'subcategory.helper_list.array' =>
                __('platform.catalog.subcategories.validation.helper_list.array'),

            'subcategory.helper_list.*.title.required_with' =>
                __('platform.catalog.subcategories.validation.helper_list.title.required'),

            'subcategory.helper_list.*.title.max' =>
                __('platform.catalog.subcategories.validation.helper_list.title.max'),

            'subcategory.helper_list.*.description.max' =>
                __('platform.catalog.subcategories.validation.helper_list.description.max'),
        ], $this->slugMessages('subcategory.slug'));
    }
}
