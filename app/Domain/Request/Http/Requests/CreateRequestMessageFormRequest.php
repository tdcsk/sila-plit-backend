<?php

declare(strict_types=1);

namespace App\Domain\Request\Http\Requests;

use App\Domain\Request\Enums\RequestTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CreateRequestMessageFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'regex:/^\+?[0-9\-\(\)\s]+$/',
                'max:20',
            ],
            'type' => [
                'required',
                Rule::enum(RequestTypeEnum::class),
            ],
            'meta' => ['nullable', 'array'],
        ];

        $typeValue = $this->input('type');

        if ($typeValue && RequestTypeEnum::tryFrom($typeValue)) {

            $typeEnum = RequestTypeEnum::from($typeValue);

            $rules = array_merge($rules, $typeEnum->metaRules());
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'meta.product_id.required' =>
                __('validation.requests.product.required'),

            'meta.product_id.exists' =>
                __('validation.requests.product.not_found'),

            'name.required' =>
                __('validation.requests.name.required'),

            'name.max' =>
                __('validation.requests.name.max'),

            'phone.required' =>
                __('validation.requests.phone.required'),

            'phone.regex' =>
                __('validation.requests.phone.invalid'),

            'phone.max' =>
                __('validation.requests.phone.max'),

            'type.required' =>
                __('validation.requests.type.required'),

            'type.enum' =>
                __('validation.requests.type.invalid'),

            'meta.message.required' =>
                __('validation.requests.meta.message.required'),

            'meta.message.max' =>
                __('validation.requests.meta.message.max'),
        ];
    }
}
