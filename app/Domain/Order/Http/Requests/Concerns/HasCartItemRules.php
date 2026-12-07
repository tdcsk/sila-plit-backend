<?php

declare(strict_types=1);

namespace App\Domain\Order\Http\Requests\Concerns;

trait HasCartItemRules
{
    protected function cartItemRules(): array
    {
        return [
            'items'              => ['required', 'array', 'min:1', 'max:200'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.unit_id'    => ['required', 'integer', 'exists:units,id'],
            'items.*.quantity'   => ['required', 'integer', 'min:1', 'max:100000'],
        ];
    }

    protected function cartItemMessages(): array
    {
        return [
            'items.required' => __('validation.order.items.required'),
            'items.array'    => __('validation.order.items.array'),
            'items.min'      => __('validation.order.items.min'),
            'items.max'      => __('validation.order.items.max'),

            'items.*.product_id.required' => __('validation.order.items.product_id.required'),
            'items.*.product_id.integer'  => __('validation.order.items.product_id.integer'),
            'items.*.product_id.exists'   => __('validation.order.items.product_id.exists'),

            'items.*.unit_id.required' => __('validation.order.items.unit_id.required'),
            'items.*.unit_id.integer'  => __('validation.order.items.unit_id.integer'),
            'items.*.unit_id.exists'   => __('validation.order.items.unit_id.exists'),

            'items.*.quantity.required' => __('validation.order.items.quantity.required'),
            'items.*.quantity.integer'  => __('validation.order.items.quantity.integer'),
            'items.*.quantity.min'      => __('validation.order.items.quantity.min'),
            'items.*.quantity.max'      => __('validation.order.items.quantity.max'),
        ];
    }

    protected function cartItemAttributes(): array
    {
        return [
            'items'              => __('validation.order.attributes.items'),
            'items.*.product_id' => __('validation.order.attributes.product_id'),
            'items.*.unit_id'    => __('validation.order.attributes.unit_id'),
            'items.*.quantity'   => __('validation.order.attributes.quantity'),
        ];
    }
}
