<?php

declare(strict_types=1);

namespace App\Admin\Resources\Profile\Layouts;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;

/**
 * Форма смены пароля администратора.
 */
final class AdminPasswordLayout extends Rows
{
    /**
     * @return array<int,\Orchid\Screen\Field>
     */
    protected function fields(): array
    {
        return [
            Input::make('old_password')
                ->type('password')
                ->title(__('platform.profile.fields.old_password'))
                ->placeholder(__('platform.profile.placeholders.old_password'))
                ->help(__('platform.profile.hints.old_password')),

            Input::make('password')
                ->type('password')
                ->title(__('platform.profile.fields.password'))
                ->placeholder(__('platform.profile.placeholders.password'))
                ->help(__('platform.profile.hints.password')),

            Input::make('password_confirmation')
                ->type('password')
                ->title(__('platform.profile.fields.password_confirmation'))
                ->placeholder(__('platform.profile.placeholders.password_confirmation'))
                ->help(__('platform.profile.hints.password_confirmation')),
        ];
    }
}
