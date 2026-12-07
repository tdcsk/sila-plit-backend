<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Admins;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Валидация формы администратора в Orchid.
 */
final class AdminFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $adminId = (int) ($this->route('admin')?->id ?? 0);

        return [
            'admin.name' => ['required', 'string', 'max:255'],
            'admin.email' => ['required', 'string', 'email', 'max:255', 'unique:admins,email,' . $adminId],
            'admin.password' => ['nullable', 'string', 'min:6', 'max:255'],
            'admin.is_active' => ['nullable', 'boolean'],
            'admin.role_id' => ['required', 'integer'],
        ];
    }

    /**
     * Сообщения (пока RU).
     *
     * @return array<string,string>
     */
    public function messages(): array
    {
        return [
            'admin.name.required' => __('platform.validation.admin.name.required'),
            'admin.name.string' => __('platform.validation.admin.name.string'),
            'admin.name.max' => __('platform.validation.admin.name.max'),

            'admin.email.required' => __('platform.validation.admin.email.required'),
            'admin.email.email' => __('platform.validation.admin.email.email'),
            'admin.email.unique' => __('platform.validation.admin.email.unique'),
            'admin.email.max' => __('platform.validation.admin.email.max'),

            'admin.password.min' => __('platform.validation.admin.password.min'),
            'admin.password.max' => __('platform.validation.admin.password.max'),

            'admin.is_active.boolean' => __('platform.validation.admin.is_active.boolean'),

            'admin.role_id.integer' => __('platform.validation.admin.role_id.integer'),
        ];
    }
}
