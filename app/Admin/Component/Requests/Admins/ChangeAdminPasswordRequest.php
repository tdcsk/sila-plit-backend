<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Admins;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Валидация смены пароля администратора.
 */
final class ChangeAdminPasswordRequest extends FormRequest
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
        return [
            'old_password' => [
                'nullable',
                'current_password:admin',
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ];
    }

    /**
     * @return array<string,string>
     */
    public function messages(): array
    {
        return [
            'old_password.required' => __('platform.validation.admin.password.old_required'),
            'old_password.current_password' => __('platform.validation.admin.password.old_invalid'),

            'password.required' => __('platform.validation.admin.password.required'),
            'password.min' => __('platform.validation.admin.password.min'),
            'password.confirmed' => __('platform.validation.admin.password.confirmed'),
        ];
    }
}
