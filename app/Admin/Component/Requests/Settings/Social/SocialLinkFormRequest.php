<?php

declare(strict_types=1);

namespace App\Admin\Component\Requests\Settings\Social;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class SocialLinkFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = (int) $this->input('social.id');

        $rules = [
            'social.id' => ['nullable', 'integer'],
            'social.name' => ['required', 'string', 'max:255'],
            'social.url' => ['required', 'string', 'max:2048'],
            'social.attachment_id' => ['nullable', 'integer'],
            'social.is_active' => ['nullable', 'boolean'],
            'social.sort_order' => ['nullable', 'integer', 'min:0'],
        ];

        if (!$id) {
            $rules['social.key'] = [
                'required',
                'string',
                'max:50',
                Rule::unique('social_links', 'key')->ignore($id),
            ];
        }

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        $image = data_get($this->input('social'), 'image');

        if (is_array($image)) {
            $this->merge([
                'social' => array_merge(
                    $this->input('social', []),
                    ['attachment_id' => $image[0] ?? null]
                ),
            ]);
        }
    }
}
