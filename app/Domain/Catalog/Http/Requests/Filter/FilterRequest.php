<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Requests\Filter;

use Illuminate\Foundation\Http\FormRequest;

final class FilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'slug' => [
                'nullable',
                'string',
                'max:150',
            ],
            'model' => [
                'nullable',
                'string',
                'in:subcategory,group',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.string' => __('validation.catalog.filter.slug.string'),
            'slug.max'    => __('validation.catalog.filter.slug.max'),
            'model.in' => __('validation.catalog.filter.model.in'),
        ];
    }

    public function attributes(): array
    {
        return [
            'slug'  => __('validation.catalog.attributes.slug'),
            'model' => __('validation.catalog.attributes.model'),
        ];
    }

    /**
     * Безопасно получить slug
     */
    public function slug(): ?string
    {
        return $this->validated()['slug'] ?? null;
    }

    /**
     * Безопасно получить model
     */
    public function model(): ?string
    {
        return $this->validated()['model'] ?? null;
    }
}
