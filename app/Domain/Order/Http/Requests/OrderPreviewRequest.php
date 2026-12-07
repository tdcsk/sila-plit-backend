<?php

declare(strict_types=1);

namespace App\Domain\Order\Http\Requests;

use App\Domain\Order\Http\Requests\Concerns\HasCartItemRules;
use Illuminate\Foundation\Http\FormRequest;

final class OrderPreviewRequest extends FormRequest
{
    use HasCartItemRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->cartItemRules();
    }

    public function messages(): array
    {
        return $this->cartItemMessages();
    }

    public function attributes(): array
    {
        return $this->cartItemAttributes();
    }
}
