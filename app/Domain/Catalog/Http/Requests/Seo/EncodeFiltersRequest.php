<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Requests\Seo;

use Illuminate\Foundation\Http\FormRequest;

final class EncodeFiltersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string,mixed>
     */
    public function rules(): array
    {
        return [
            'brands' => ['nullable', 'array'],
            'brands.*' => ['string', 'max:255'],

            'materials' => ['nullable', 'array'],
            'materials.*' => ['string', 'max:255'],

            'price_min' => ['nullable', 'integer', 'min:0'],
            'price_max' => ['nullable', 'integer', 'min:0'],

            'length_min' => ['nullable', 'integer', 'min:0'],
            'length_max' => ['nullable', 'integer', 'min:0'],

            'width_min' => ['nullable', 'integer', 'min:0'],
            'width_max' => ['nullable', 'integer', 'min:0'],

            'depth_min' => ['nullable', 'integer', 'min:0'],
            'depth_max' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function withValidator($validator): void
    {
        foreach (['price', 'length', 'width', 'depth'] as $prefix) {
            $validator->sometimes(
                "{$prefix}_max",
                "gte:{$prefix}_min",
                fn ($input) => isset($input["{$prefix}_min"], $input["{$prefix}_max"])
            );
        }
    }

    /**
     * Нормализуем входящие данные.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'brands' => array_values(array_filter($this->input('brands', []))),
            'materials' => array_values(array_filter($this->input('materials', []))),
        ]);
    }

    /**
     * Сообщения об ошибках.
     */
    public function messages(): array
    {
        return [
            'brands.array'    => __('validation.catalog.seo.validation.brands_array'),
            'brands.*.string' => __('validation.catalog.seo.validation.brands_string'),
            'brands.*.max'    => __('validation.catalog.seo.validation.brands_max'),

            'materials.array'    => __('validation.catalog.seo.validation.materials_array'),
            'materials.*.string' => __('validation.catalog.seo.validation.materials_string'),
            'materials.*.max'    => __('validation.catalog.seo.validation.materials_max'),

            'price_min.integer' => __('validation.catalog.seo.validation.price_min_integer'),
            'price_min.min'     => __('validation.catalog.seo.validation.price_min_min'),
            'price_max.integer' => __('validation.catalog.seo.validation.price_max_integer'),
            'price_max.min'     => __('validation.catalog.seo.validation.price_max_min'),
            'price_max.gte'     => __('validation.catalog.seo.validation.price_max_gte'),

            'length_min.integer' => __('validation.catalog.seo.validation.length_min_integer'),
            'length_min.min'     => __('validation.catalog.seo.validation.length_min_min'),
            'length_max.integer' => __('validation.catalog.seo.validation.length_max_integer'),
            'length_max.min'     => __('validation.catalog.seo.validation.length_max_min'),
            'length_max.gte'     => __('validation.catalog.seo.validation.length_max_gte'),

            'width_min.integer' => __('validation.catalog.seo.validation.width_min_integer'),
            'width_min.min'     => __('validation.catalog.seo.validation.width_min_min'),
            'width_max.integer' => __('validation.catalog.seo.validation.width_max_integer'),
            'width_max.min'     => __('validation.catalog.seo.validation.width_max_min'),
            'width_max.gte'     => __('validation.catalog.seo.validation.width_max_gte'),

            'depth_min.integer' => __('validation.catalog.seo.validation.depth_min_integer'),
            'depth_min.min'     => __('validation.catalog.seo.validation.depth_min_min'),
            'depth_max.integer' => __('validation.catalog.seo.validation.depth_max_integer'),
            'depth_max.min'     => __('validation.catalog.seo.validation.depth_max_min'),
            'depth_max.gte'     => __('validation.catalog.seo.validation.depth_max_gte'),
        ];
    }

    /**
     * Человекочитаемые названия полей.
     */
    public function attributes(): array
    {
        return [
            'brands'    => __('validation.catalog.seo.attributes.brands'),
            'materials' => __('validation.catalog.seo.attributes.materials'),

            'price_min' => __('validation.catalog.seo.attributes.price_min'),
            'price_max' => __('validation.catalog.seo.attributes.price_max'),

            'length_min' => __('validation.catalog.seo.attributes.length_min'),
            'length_max' => __('validation.catalog.seo.attributes.length_max'),

            'width_min' => __('validation.catalog.seo.attributes.width_min'),
            'width_max' => __('validation.catalog.seo.attributes.width_max'),

            'depth_min' => __('validation.catalog.seo.attributes.depth_min'),
            'depth_max' => __('validation.catalog.seo.attributes.depth_max'),
        ];
    }
}
