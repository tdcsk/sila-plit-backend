<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Catalog\Unit;

use App\Admin\Support\Validation\SlugRules;
use Illuminate\Foundation\Http\FormRequest;

final class UnitFormRequest extends FormRequest
{
    use SlugRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unitId = (int)($this->input('unit.id') ?? 0);

        return [
            'unit.id' => ['nullable', 'integer', 'min:1'],
            'unit.title' => ['required', 'string', 'max:255'],
            'unit.slug' => $this->slugRules(
                table: 'units',
                ignoreId: $unitId,
            ),
            'unit.sort_order' => ['nullable', 'integer'],
            'unit.is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $data = $this->input('unit', []);
        unset($data['is_system']);
        $this->merge(['unit' => $data]);
    }

    public function messages(): array
    {
        return array_merge([
            'unit.title.required' =>
                __('platform.catalog.units.validation.title.required'),
            'unit.title.max' =>
                __('platform.catalog.units.validation.title.max'),
            'unit.sort_order.integer' =>
                __('platform.catalog.units.validation.sort_order.integer'),
        ], $this->slugMessages('unit.slug'));
    }
}
