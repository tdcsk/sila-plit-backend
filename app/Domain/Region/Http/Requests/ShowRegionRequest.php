<?php

declare(strict_types=1);

namespace App\Domain\Region\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ShowRegionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => $this->route('code'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'exists:regions,code',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' =>
                __('validation.regions.code.required'),

            'code.exists' =>
                __('validation.regions.code.exists'),
        ];
    }

    public function getCode(): string
    {
        return (string) $this->route('code');
    }
}
