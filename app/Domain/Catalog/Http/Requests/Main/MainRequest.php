<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Http\Requests\Main;

use Illuminate\Foundation\Http\FormRequest;

final class MainRequest extends FormRequest
{
    private const DEFAULT_LIMIT = 15;
    private const MAX_LIMIT = 100;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'limit' => ['nullable', 'integer', 'min:1', 'max:' . self::MAX_LIMIT],
        ];
    }

    public function messages(): array
    {
        return [
            'limit.integer' => __('api.main.validation.limit.integer'),
            'limit.min'     => __('api.main.validation.limit.min'),
            'limit.max'     => __('api.main.validation.limit.max'),
        ];
    }

    public function limit(): int
    {
        $data = $this->validated();

        $limit = (int)($data['limit'] ?? self::DEFAULT_LIMIT);

        if ($limit < 1) {
            $limit = self::DEFAULT_LIMIT;
        }

        return min($limit, self::MAX_LIMIT);
    }
}
