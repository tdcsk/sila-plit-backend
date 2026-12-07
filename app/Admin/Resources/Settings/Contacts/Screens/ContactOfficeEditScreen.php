<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Contacts\Screens;

use App\Admin\Component\Actions\Settings\Contacts\CreateContactOfficeAction;
use App\Admin\Component\Actions\Settings\Contacts\UpdateContactOfficeAction;
use App\Admin\Component\Requests\Settings\Contacts\ContactOfficeFormRequest;
use App\Admin\Resources\Settings\Contacts\Layouts\ContactOfficeEditLayout;
use App\Domain\Contact\Models\Contact;
use App\Domain\Contact\Models\ContactOffice;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;

final class ContactOfficeEditScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.contacts.edit'];
    }

    /**
     * Мы поддерживаем:
     * - создание: /contacts/{contact}/offices/create
     * - редактирование: /contacts/{contact}/offices/{office}/edit
     */
    public function query(Contact $contact, ?ContactOffice $office = null): array
    {
        $office ??= new ContactOffice();

        return [
            'contact' => $contact,
            'id' => $office->id,
            'office' => [
                'id'        => $office->id,
                'name'      => $office->name,
                'address'   => $office->address,
                'latitude'  => $office->latitude,
                'longitude' => $office->longitude,
            ],
        ];
    }

    public function name(): ?string
    {
        $officeId = (int) (request()->route('office')?->id ?? 0);

        return $officeId > 0
            ? __('platform.contacts.offices.screens.edit.title')
            : __('platform.contacts.offices.screens.create.title');
    }

    public function commandBar(): array
    {
        /** @var Contact $contact */
        $contact = request()->route('contact');

        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.contacts.view', $contact),

            Button::make(__('platform.common.save'))
                ->icon('bs.check-circle')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            ContactOfficeEditLayout::class,
        ];
    }

    public function save(
        Contact $contact,
        ContactOfficeFormRequest $request,
        CreateContactOfficeAction $create,
        UpdateContactOfficeAction $update,
    ): RedirectResponse {

        $data = $request->validated();

        $officeId = (int) data_get($data, 'office.id', 0);

        if ($officeId > 0) {
            $office = ContactOffice::findOrFail($officeId);
            $update->run($office, $data);
        } else {
            $create->run($contact, $data);
        }

        Toast::success(__('platform.contacts.offices.toasts.saved'));

        return redirect()->route('platform.contacts.view', $contact);
    }
}
