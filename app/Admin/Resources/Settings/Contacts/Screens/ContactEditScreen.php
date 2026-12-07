<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Contacts\Screens;

use App\Admin\Component\Actions\Settings\Contacts\CreateContactAction;
use App\Admin\Component\Actions\Settings\Contacts\UpdateContactAction;
use App\Admin\Component\Requests\Settings\Contacts\ContactFormRequest;
use App\Admin\Resources\Settings\Contacts\Layouts\ContactEditLayout;
use App\Domain\Contact\Models\Contact;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Illuminate\Http\RedirectResponse;
use Orchid\Support\Facades\Toast;

final class ContactEditScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.contacts.edit'];
    }

    public function query(Contact $contact): array
    {
        return [
            'contact' => [
                'id'            => $contact->id,
                'region_id'     => $contact->region_id,
                'phone'         => $contact->phone,
                'email'         => $contact->email,
                'work_schedule' => $contact->work_schedule?->value,
            ],
        ];
    }

    public function name(): ?string
    {
        return __('platform.contacts.screens.edit.title');
    }

    public function commandBar(): array
    {
        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.contacts'),

            Button::make(__('platform.common.save'))
                ->method('save')
                ->icon('bs.check-circle'),
        ];
    }

    public function layout(): array
    {
        return [
            ContactEditLayout::class,
        ];
    }

    public function save(
        ContactFormRequest $request,
        CreateContactAction $create,
        UpdateContactAction $update,
    ): RedirectResponse {

        $data = $request->validated();

        $contactId = (int) data_get($data, 'contact.id', 0);

        if ($contactId > 0) {
            $contact = Contact::findOrFail($contactId);
            $update->run($contact, $data);
        } else {
            $create->run($data);
        }

        Toast::success(__('platform.contacts.toasts.saved'));

        return redirect()->route('platform.contacts');
    }
}
