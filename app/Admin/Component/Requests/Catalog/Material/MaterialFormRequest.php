<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Catalog\Material;

use App\Admin\Support\Validation\SlugRules;
use Illuminate\Foundation\Http\FormRequest;

final class MaterialFormRequest extends FormRequest
{
    use SlugRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $materialId = (int) ($this->input('material.id') ?? 0);

        return [
            'material.id' => ['nullable', 'integer', 'min:1'],
            'material.title' => ['required', 'string', 'max:255'],
            'material.slug' => $this->slugRules(
                table: 'materials',
                ignoreId: $materialId,
            ),
            'material.sort_order' => ['nullable', 'integer'],
            'material.is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return array_merge([
            'material.title.required' =>
                __('platform.catalog.materials.validation.title.required'),
            'material.title.max' =>
                __('platform.catalog.materials.validation.title.max'),
            'material.sort_order.integer' =>
                __('platform.catalog.materials.validation.sort_order.integer'),
        ], $this->slugMessages('material.slug'));
    }
}
