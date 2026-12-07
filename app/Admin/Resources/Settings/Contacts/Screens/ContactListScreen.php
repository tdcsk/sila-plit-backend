<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Contacts\Screens;

use App\Admin\Resources\Settings\Contacts\Layouts\ContactTableLayout;
use App\Domain\Contact\Models\Contact;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;

final class ContactListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.contacts.view'];
    }

    public function name(): ?string
    {
        return __('platform.contacts.screens.list.title');
    }

    public function description(): ?string
    {
        return __('platform.contacts.screens.list.description');
    }

    public function query(): array
    {
        return [
            'contacts' => Contact::query()
                ->with('region')
                ->orderByDesc('id')
                ->paginate(),
        ];
    }

    public function commandBar(): array
    {
        return [
            Link::make(__('platform.common.create'))
                ->icon('bs.plus')
                ->route('platform.contacts.create'),
        ];
    }

    public function layout(): array
    {
        return [
            ContactTableLayout::class,
        ];
    }
}
