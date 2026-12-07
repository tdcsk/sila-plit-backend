<?php

declare(strict_types=1);

namespace App\Admin\Resources\Admin\Layouts;

use Orchid\Screen\Field;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Rows;
use Orchid\Platform\Models\Role;

/**
 * Форма администратора.
 */
final class AdminEditLayout extends Rows
{
    /**
     * @return array<int,Field>
     */
    public function fields(): array
    {
        return [
            Input::make('admin.name')
                ->type('text')
                ->max(255)
                ->required()
                ->title(__('platform.admins.fields.name'))
                ->placeholder(__('platform.admins.placeholders.name'))
                ->help(__('platform.admins.hints.name')),

            Input::make('admin.email')
                ->type('email')
                ->max(255)
                ->required()
                ->title(__('platform.admins.fields.email'))
                ->placeholder(__('platform.admins.placeholders.email'))
                ->help(__('platform.admins.hints.email')),

            Input::make('admin.password')
                ->type('password')
                ->max(255)
                ->title(__('platform.admins.fields.password'))
                ->placeholder(__('platform.admins.placeholders.password'))
                ->help(__('platform.admins.hints.password')),

            Relation::make('admin.role_id')
                ->title(__('platform.admins.fields.role'))
                ->fromModel(Role::class, 'name', 'id')
                ->chunk(100)
                ->required()
                ->help(__('platform.admins.hints.role')),

            Switcher::make('admin.is_active')
                ->sendTrueOrFalse()
                ->title(__('platform.admins.fields.is_active'))
                ->help(__('platform.admins.hints.is_active')),
        ];
    }
}
