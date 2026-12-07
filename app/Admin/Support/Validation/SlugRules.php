<?php

declare(strict_types=1);

namespace App\Admin\Support\Validation;

use Illuminate\Validation\Rule;

trait SlugRules
{
    protected function slugRules(
        string $table,
        ?int $ignoreId = null,
        string $column = 'slug'
    ): array {
        return [
            'nullable',
            'string',
            'max:200',
            'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',

            Rule::unique($table, $column)
                ->ignore($ignoreId),
        ];
    }

    protected function slugMessages(string $prefix = 'slug'): array
    {
        return [
            "{$prefix}.regex" =>
                __('validation.slug.format'),

            "{$prefix}.unique" =>
                __('validation.slug.unique'),
        ];
    }
}
