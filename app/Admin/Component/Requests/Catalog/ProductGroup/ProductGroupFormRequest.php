<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Catalog\ProductGroup;

use App\Admin\Support\Validation\SlugRules;
use App\Domain\Catalog\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ProductGroupFormRequest extends FormRequest
{
    use SlugRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $groupId = (int) ($this->input('group.id') ?? 0);
        $subcategoryId = (int) ($this->input('group.subcategory_id') ?? 0);

        return [
            'group.id' => ['nullable', 'integer', 'min:1'],
            'group.subcategory_id' => [
                'required',
                'integer',
                Rule::exists('subcategories', 'id'),
            ],
            'group.h1' => ['required', 'string', 'max:255'],
            'group.slug' => $this->slugRules(
                table: 'product_groups',
                ignoreId: $groupId,
            ),
            'group.helper_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'group.helper_description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'group.helper_list' => [
                'nullable',
                'array',
            ],

            'group.helper_list.*.title' => [
                'required_with:group.helper_list',
                'string',
                'max:255',
            ],

            'group.helper_list.*.description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'group.sort_order' => ['nullable', 'integer'],
            'group.is_active' => ['nullable', 'boolean'],
            'group.products' => ['nullable', 'array'],
            'group.products.*' => [
                'integer',
                Rule::exists('products', 'id')
                    ->where('is_active', true),
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $products = data_get($this->input('group'), 'products');

        if (!is_array($products)) {
            $this->merge([
                'group' => array_merge(
                    $this->input('group', []),
                    ['products' => []]
                ),
            ]);
        }
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {

            $subcategoryId = (int) data_get($this->input(), 'group.subcategory_id');
            $productIds = data_get($this->input(), 'group.products', []);

            if (!$subcategoryId || empty($productIds)) {
                return;
            }

            $validProductIds = Product::query()
                ->whereHas('subcategories', function ($q) use ($subcategoryId) {
                    $q->where('subcategories.id', $subcategoryId);
                })
                ->whereIn('id', $productIds)
                ->pluck('id')
                ->toArray();

            $diff = array_diff($productIds, $validProductIds);

            if (!empty($diff)) {
                $validator->errors()->add(
                    'group.products',
                    __('platform.catalog.product_groups.validation.products.invalid')
                );
            }
        });
    }

    public function messages(): array
    {
        return array_merge([
            'group.h1.required' => __('platform.catalog.product_groups.validation.h1.required'),
            'group.h1.max' => __('platform.catalog.product_groups.validation.h1.max'),
            'group.sort_order.integer' => __('platform.catalog.product_groups.validation.sort_order.integer'),
            'group.helper_title.max' =>
                __('platform.catalog.product_groups.validation.helper_title.max'),

            'group.helper_description.max' =>
                __('platform.catalog.product_groups.validation.helper_description.max'),

            'group.helper_list.array' =>
                __('platform.catalog.product_groups.validation.helper_list.array'),

            'group.helper_list.*.title.required_with' =>
                __('platform.catalog.product_groups.validation.helper_list.title.required'),

            'group.helper_list.*.title.max' =>
                __('platform.catalog.product_groups.validation.helper_list.title.max'),

            'group.helper_list.*.description.max' =>
                __('platform.catalog.product_groups.validation.helper_list.description.max'),
        ], $this->slugMessages('group.slug'));
    }
}
