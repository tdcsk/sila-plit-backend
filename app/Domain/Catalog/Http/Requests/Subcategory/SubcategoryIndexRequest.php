<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Requests\Subcategory;

use Illuminate\Foundation\Http\FormRequest;

final class SubcategoryIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'category_slug' => (string) $this->route('categorySlug'),
        ]);
    }

    public function rules(): array
    {
        return [
            'category_slug' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_slug.required' =>
                __('validation.catalog.category.slug.required'),
            'category_slug.string' =>
                __('validation.catalog.category.slug.string'),
            'category_slug.max' =>
                __('validation.catalog.category.slug.max'),
        ];
    }
}
