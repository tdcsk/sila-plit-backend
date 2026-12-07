<?php

declare(strict_types=1);

namespace App\Admin\Resources\Profile\Layouts;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;

/**
 * Форма редактирования профиля администратора.
 */
final class AdminEditLayout extends Rows
{
    /**
     * @return array<int,\Orchid\Screen\Field>
     */
    protected function fields(): array
    {
        return [
            Input::make('admin.name')
                ->type('text')
                ->required()
                ->max(255)
                ->title(__('platform.profile.fields.name'))
                ->placeholder(__('platform.profile.placeholders.name'))
                ->help(__('platform.profile.hints.name')),

            Input::make('admin.email')
                ->type('email')
                ->required()
                ->max(255)
                ->title(__('platform.profile.fields.email'))
                ->placeholder(__('platform.profile.placeholders.email'))
                ->help(__('platform.profile.hints.email')),
        ];
    }
}
