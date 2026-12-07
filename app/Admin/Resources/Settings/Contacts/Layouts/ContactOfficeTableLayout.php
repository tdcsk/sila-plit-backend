<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Contacts\Layouts;

use App\Domain\Contact\Models\ContactOffice;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

final class ContactOfficeTableLayout extends Table
{
    /**
     * В query() мы отдаём 'contact' => Contact, а Offices берём как relation:
     * target указываем как dot-notation.
     */
    protected $target = 'contact.offices';

    protected function columns(): iterable
    {
        return [

            TD::make('id', 'ID'),

            TD::make('name', __('platform.contacts.offices.fields.name')),

            TD::make('address', __('platform.contacts.offices.fields.address'))
                ->width('45%'),

            TD::make('coordinates', __('platform.contacts.offices.fields.coordinates'))
                ->render(function (ContactOffice $office): string {
                    if ($office->latitude === null || $office->longitude === null) {
                        return '—';
                    }

                    return $office->latitude . ', ' . $office->longitude;
                }),

            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_CENTER)
                ->render(function (ContactOffice $office) {
                    /** @var \App\Domain\Contact\Models\Contact $contact */
                    $contact = request()->route('contact');

                    return Link::make(__('platform.common.edit'))
                        ->icon('bs.pencil')
                        ->route('platform.contacts.offices.edit', [
                            'contact' => $contact,
                            'office'  => $office,
                        ]);
                }),

        ];
    }
}
