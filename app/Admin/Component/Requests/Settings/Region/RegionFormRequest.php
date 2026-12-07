<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Settings\Region;

use App\Admin\Support\Validation\SlugRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Валидация формы региона в Orchid.
 */
final class RegionFormRequest extends FormRequest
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
        $regionId = (int) ($this->input('region.id') ?? 0);

        return [
            'region.id' => ['nullable', 'integer', 'min:1'],

            'region.slug' => $this->slugRules(
                table: 'regions',
                ignoreId: $regionId,
            ),

            'region.code' => [
                $regionId ? 'nullable' : 'required',
                'string',
                'max:50',
                Rule::unique('regions', 'code')->ignore($regionId),
            ],

            'region.name' => [
                'required',
                'string',
                'max:255',
            ],

            'region.sort_order' => [
                'nullable',
                'integer',
            ],

            'region.is_active' => [
                'nullable',
            ],

            'region.is_default' => [
                'nullable',
            ],

            'region.hero_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'region.hero_description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'region.legal_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'region.legal_from_year' => [
                'nullable',
                'integer',
                'digits:4',
            ],

            'region.legal_to_year' => [
                'nullable',
                'integer',
                'digits:4',
            ],

            'region.helper_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'region.helper_description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'region.legal_inn' => [
                'nullable',
                'string',
                'max:20',
            ],

            'region.legal_ogrn' => [
                'nullable',
                'string',
                'max:20',
            ],

            'region.legal_address' => [
                'nullable',
                'string',
                'max:500',
            ],

            'region.helper_list' => [
                'nullable',
                'array',
            ],

            'region.helper_list.*.title' => [
                'required_with:region.helper_list',
                'string',
                'max:255',
            ],

            'region.helper_list.*.description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'region.current_price_list_id' => [
                'nullable',
                'integer',
                Rule::exists('price_lists', 'id'),
            ],
        ];
    }

    /**
     * Сообщения (RU).
     *
     * @return array<string,string>
     */
    public function messages(): array
    {
        return array_merge([
            'region.code.required' => __('platform.regions.validation.code.required'),
            'region.code.unique' => __('platform.regions.validation.code.unique'),
            'region.code.max' => __('platform.regions.validation.code.max'),
            'region.name.required' => __('platform.regions.validation.name.required'),
            'region.name.max' => __('platform.regions.validation.name.max'),
            'region.sort_order.integer' => __('platform.regions.validation.sort_order.integer'),
            'region.hero_title.max' =>
                __('platform.regions.validation.hero_title.max'),
            'region.hero_description.max' =>
                __('platform.regions.validation.hero_description.max'),
            'region.legal_name.max' =>
                __('platform.regions.validation.legal_name.max'),
            'region.legal_from_year.integer' =>
                __('platform.regions.validation.legal_from_year.integer'),
            'region.legal_from_year.digits' =>
                __('platform.regions.validation.legal_from_year.digits'),
            'region.legal_to_year.integer' =>
                __('platform.regions.validation.legal_to_year.integer'),
            'region.legal_to_year.digits' =>
                __('platform.regions.validation.legal_to_year.digits'),
            'region.helper_title.max' =>
                __('platform.regions.validation.helper_title.max'),
            'region.helper_description.max' =>
                __('platform.regions.validation.helper_description.max'),
            'region.legal_inn.max' =>
                __('platform.regions.validation.legal_inn.max'),
            'region.legal_ogrn.max' =>
                __('platform.regions.validation.legal_ogrn.max'),
            'region.legal_address.max' =>
                __('platform.regions.validation.legal_address.max'),
            'region.helper_list.array' =>
                __('platform.regions.validation.helper_list.array'),
            'region.helper_list.*.title.required_with' =>
                __('platform.regions.validation.helper_list.title.required'),
            'region.helper_list.*.title.max' =>
                __('platform.regions.validation.helper_list.title.max'),
            'region.helper_list.*.description.max' =>
                __('platform.regions.validation.helper_list.description.max'),
            'region.current_price_list_id.exists' =>
                __('platform.regions.validation.price_list.exists'),
        ], $this->slugMessages('region.slug'));
    }
}
