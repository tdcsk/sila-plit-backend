<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Catalog\Category;

use App\Admin\Support\Validation\SlugRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Валидация формы категории в Orchid.
 */
final class CategoryFormRequest extends FormRequest
{
    use SlugRules;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $categoryId = (int) ($this->input('category.id') ?? 0);

        return [
            'category.id' => ['nullable', 'integer', 'min:1'],
            'category.h1' => [
                'required',
                'string',
                'max:255',
            ],
            'category.slug' => $this->slugRules(
                table: 'categories',
                ignoreId: $categoryId,
            ),
            'category.seo_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'category.seo_description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'category.helper_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'category.helper_description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'category.helper_list' => [
                'nullable',
                'array',
            ],
            'category.helper_list.*.title' => [
                'required_with:category.helper_list',
                'string',
                'max:255',
            ],
            'category.helper_list.*.description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'category.sort_order' => [
                'nullable',
                'integer',
            ],
            'category.is_active' => [
                'nullable',
            ],
            'category.preview_attachment_id' => [
                'nullable',
                'integer',
                Rule::exists('attachments', 'id'),
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $preview = data_get($this->input('category'), 'preview');

        if (is_array($preview)) {
            $this->merge([
                'category' => array_merge(
                    $this->input('category', []),
                    [
                        'preview_attachment_id' => $preview[0] ?? null,
                    ]
                ),
            ]);
        }
    }

    /**
     * Сообщения (RU).
     */
    public function messages(): array
    {
        return array_merge([
            'category.h1.required' =>
                __('platform.catalog.categories.validation.h1.required'),
            'category.h1.max' =>
                __('platform.catalog.categories.validation.h1.max'),
            'category.seo_title.max' =>
                __('platform.catalog.categories.validation.seo_title.max'),
            'category.seo_description.max' =>
                __('platform.catalog.categories.validation.seo_description.max'),
            'category.helper_title.max' =>
                __('platform.catalog.categories.validation.helper_title.max'),
            'category.helper_description.max' =>
                __('platform.catalog.categories.validation.helper_description.max'),
            'category.sort_order.integer' =>
                __('platform.catalog.categories.validation.sort_order.integer'),
            'category.helper_list.array' => __('platform.catalog.categories.validation.helper_list.array'),
            'category.helper_list.*.title.required_with' => __('platform.catalog.categories.validation.helper_list.title.required'),
            'category.helper_list.*.title.max' => __('platform.catalog.categories.validation.helper_list.title.max'),
            'category.helper_list.*.description.max' => __('platform.catalog.categories.validation.helper_list.description.max'),
        ], $this->slugMessages('category.slug'));
    }
}
