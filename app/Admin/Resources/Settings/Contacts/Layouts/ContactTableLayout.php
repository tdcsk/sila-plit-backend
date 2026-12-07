<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Contacts\Layouts;

use App\Domain\Contact\Models\Contact;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\DropDown;

final class ContactTableLayout extends Table
{
    protected $target = 'contacts';

    protected function columns(): iterable
    {
        return [

            TD::make('id', 'ID'),

            TD::make('region.name', __('platform.contacts.fields.region')),

            TD::make('phone', __('platform.contacts.fields.phone')),

            TD::make('email', __('platform.contacts.fields.email')),

            TD::make('work_schedule', __('platform.contacts.fields.schedule'))
                ->render(fn (Contact $contact) =>
                    $contact->work_schedule->label()
                ),

            TD::make(__('platform.common.actions'))
                ->render(fn (Contact $contact) => DropDown::make()
                    ->icon('bs.three-dots-vertical')
                    ->list([
                        Link::make(__('platform.common.view'))
                            ->route('platform.contacts.view', $contact)
                            ->icon('bs.eye'),

                        Link::make(__('platform.common.edit'))
                            ->route('platform.contacts.edit', $contact)
                            ->icon('bs.pencil'),
                    ])
                ),

        ];
    }
}
