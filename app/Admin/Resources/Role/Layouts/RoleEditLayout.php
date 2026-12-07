<?php

declare(strict_types=1);

namespace App\Admin\Resources\Role\Layouts;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;

/**
 * Основная форма роли.
 */
final class RoleEditLayout extends Rows
{
    /**
     * @return array<int,\Orchid\Screen\Field>
     */
    public function fields(): array
    {
        return [
            Input::make('role.id')
                ->type('hidden'),

            Input::make('role.name')
                ->type('text')
                ->required()
                ->max(255)
                ->title(__('platform.roles.fields.name'))
                ->placeholder(__('platform.roles.placeholders.name'))
                ->help(__('platform.roles.hints.name')),

            Input::make('role.slug')
                ->type('text')
                ->required()
                ->max(255)
                ->title(__('platform.roles.fields.slug'))
                ->placeholder(__('platform.roles.placeholders.slug'))
                ->help(__('platform.roles.hints.slug')),
        ];
    }
}
