<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Admins;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Валидация обновления профиля администратора.
 */
final class UpdateAdminProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * @return array<string, array<int,mixed>>
     */
    public function rules(): array
    {
        $adminId = (int) auth('admin')->id();

        return [
            'admin.name' => [
                'required',
                'string',
                'max:255',
            ],
            'admin.email' => [
                'required',
                'email',
                'max:255',
                'unique:admins,email,' . $adminId,
            ],
        ];
    }

    /**
     * @return array<string,string>
     */
    public function messages(): array
    {
        return [
            'admin.name.required'  => __('platform.validation.admin.name.required'),
            'admin.name.string'    => __('platform.validation.admin.name.string'),
            'admin.name.max'       => __('platform.validation.admin.name.max'),

            'admin.email.required' => __('platform.validation.admin.email.required'),
            'admin.email.email'    => __('platform.validation.admin.email.email'),
            'admin.email.unique'   => __('platform.validation.admin.email.unique'),
            'admin.email.max'      => __('platform.validation.admin.email.max'),
        ];
    }
}
