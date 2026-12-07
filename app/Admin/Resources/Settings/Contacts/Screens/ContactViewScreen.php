<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Contacts\Screens;

use App\Admin\Resources\Settings\Contacts\Layouts\ContactOfficeTableLayout;
use App\Admin\Resources\Settings\Contacts\Legends\ContactInfoLegendLayout;
use App\Domain\Contact\Models\Contact;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;

final class ContactViewScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.contacts.view'];
    }

    public function query(Contact $contact): array
    {
        $contact->loadMissing(['region', 'offices']);

        return [
            'contact' => $contact,
        ];
    }

    public function name(): ?string
    {
        return __('platform.contacts.screens.view.title');
    }

    public function description(): ?string
    {
        /** @var Contact $contact */
        $contact = request()->route('contact');

        return $contact->region?->name
            ? __('platform.contacts.screens.view.description') . ': ' . $contact->region->name
            : __('platform.contacts.screens.view.description');
    }

    public function commandBar(): array
    {
        /** @var Contact $contact */
        $contact = request()->route('contact');

        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.contacts'),

            Link::make(__('platform.common.edit'))
                ->icon('bs.pencil')
                ->route('platform.contacts.edit', $contact),

            Link::make(__('platform.contacts.offices.actions.create'))
                ->icon('bs.geo-alt')
                ->route('platform.contacts.offices.create', $contact),
        ];
    }

    public function layout(): array
    {
        /** @var Contact $contact */
        $contact = request()->route('contact');

        return [
            new ContactInfoLegendLayout($contact),
            ContactOfficeTableLayout::class,
        ];
    }
}
