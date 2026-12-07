<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Contacts\Layouts;

use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;

final class ContactOfficeEditLayout extends Rows
{
    protected function fields(): array
    {
        return [

            Input::make('office.id')
                ->type('hidden'),

            Input::make('office.name')
                ->title(__('platform.contacts.offices.fields.name'))
                ->placeholder(__('platform.contacts.offices.placeholders.name'))
                ->help(__('platform.contacts.offices.hints.name'))
                ->required(),

            Input::make('office.address')
                ->title(__('platform.contacts.offices.fields.address'))
                ->placeholder(__('platform.contacts.offices.placeholders.address'))
                ->help(__('platform.contacts.offices.hints.address'))
                ->required(),

            Input::make('office.latitude')
                ->title(__('platform.contacts.offices.fields.latitude'))
                ->placeholder(__('platform.contacts.offices.placeholders.latitude'))
                ->help(__('platform.contacts.offices.hints.latitude'))
                ->type('number')
                ->step('0.0000001'),

            Input::make('office.longitude')
                ->title(__('platform.contacts.offices.fields.longitude'))
                ->placeholder(__('platform.contacts.offices.placeholders.longitude'))
                ->help(__('platform.contacts.offices.hints.longitude'))
                ->type('number')
                ->step('0.0000001'),
        ];
    }
}
