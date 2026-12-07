<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Settings\Contacts;

use Illuminate\Foundation\Http\FormRequest;

final class ContactOfficeFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'office.id' => ['nullable', 'integer', 'min:1'],

            'office.name' => [
                'required',
                'string',
                'max:255',
            ],

            'office.address' => [
                'required',
                'string',
                'max:500',
            ],

            'office.latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'office.longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'office.name.required' =>
                __('platform.contacts.validation.offices.name.required'),

            'office.name.max' =>
                __('platform.contacts.validation.offices.name.max'),

            'office.address.required' =>
                __('platform.contacts.validation.offices.address.required'),

            'office.address.max' =>
                __('platform.contacts.validation.offices.address.max'),

            'office.latitude.numeric' =>
                __('platform.contacts.validation.offices.latitude.numeric'),

            'office.latitude.between' =>
                __('platform.contacts.validation.offices.latitude.between'),

            'office.longitude.numeric' =>
                __('platform.contacts.validation.offices.longitude.numeric'),

            'office.longitude.between' =>
                __('platform.contacts.validation.offices.longitude.between'),
        ];
    }
}
