<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Requests\Subcategory;

use Illuminate\Foundation\Http\FormRequest;

final class ShowSubcategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => (string) $this->route('slug'),
        ]);
    }

    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.required' =>
                __('validation.catalog.subcategory.slug.required'),
            'slug.string' =>
                __('validation.catalog.subcategory.slug.string'),
            'slug.max' =>
                __('validation.catalog.subcategory.slug.max'),
        ];
    }
}
