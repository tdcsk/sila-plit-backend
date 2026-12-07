<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Settings\Contacts;

use App\Domain\Contact\Enums\WorkScheduleEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ContactFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $contactId = (int) data_get($this->input('contact'), 'id');

        return [
            'contact.id' => ['nullable', 'integer', 'min:1'],

            'contact.region_id' => [
                'required',
                'integer',
                'exists:regions,id',
                Rule::unique('contacts', 'region_id')->ignore($contactId),
            ],

            'contact.phone' => [
                'required',
                'string',
                'max:50',
            ],

            'contact.email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],

            'contact.work_schedule' => [
                'required',
                Rule::enum(WorkScheduleEnum::class),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'contact.region_id.required' =>
                __('platform.contacts.validation.region.required'),

            'contact.region_id.exists' =>
                __('platform.contacts.validation.region.exists'),

            'contact.region_id.unique' =>
                __('platform.contacts.validation.region.unique'),

            'contact.phone.required' =>
                __('platform.contacts.validation.phone.required'),

            'contact.phone.max' =>
                __('platform.contacts.validation.phone.max'),

            'contact.email.required' =>
                __('platform.contacts.validation.email.required'),

            'contact.email.email' =>
                __('platform.contacts.validation.email.email'),

            'contact.email.max' =>
                __('platform.contacts.validation.email.max'),

            'contact.work_schedule.required' =>
                __('platform.contacts.validation.schedule.required'),

            'contact.work_schedule.enum' =>
                __('platform.contacts.validation.schedule.invalid'),
        ];
    }
}
