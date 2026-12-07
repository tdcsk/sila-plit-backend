<?php

declare(strict_types=1);

namespace App\Domain\Order\Http\Requests;

use App\Domain\Order\Http\Requests\Concerns\HasCartItemRules;
use Illuminate\Foundation\Http\FormRequest;

final class OrderPlaceRequest extends FormRequest
{
    use HasCartItemRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge($this->cartItemRules(), [
            'name'    => ['required', 'string', 'max:255'],
            'phone'   => ['required', 'string', 'max:32'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    public function messages(): array
    {
        return array_merge($this->cartItemMessages(), [
            'name.required'    => __('validation.order.place.name.required'),
            'name.string'      => __('validation.order.place.name.string'),
            'name.max'         => __('validation.order.place.name.max'),

            'phone.required'   => __('validation.order.place.phone.required'),
            'phone.string'     => __('validation.order.place.phone.string'),
            'phone.max'        => __('validation.order.place.phone.max'),

            'comment.string'   => __('validation.order.place.comment.string'),
            'comment.max'      => __('validation.order.place.comment.max'),
        ]);
    }

    public function attributes(): array
    {
        return array_merge($this->cartItemAttributes(), [
            'name'    => __('validation.order.place.attributes.name'),
            'phone'   => __('validation.order.place.attributes.phone'),
            'comment' => __('validation.order.place.attributes.comment'),
        ]);
    }
}
