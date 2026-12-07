<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;

final class ShowCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => (string) $this->route('slug'),
        ]);
    }

    public function messages(): array
    {
        return [
            'slug.required' =>
                __('validation.catalog.category.slug.required'),
            'slug.string' =>
                __('validation.catalog.category.slug.string'),
            'slug.max' =>
                __('validation.catalog.category.slug.max'),
        ];
    }
}
