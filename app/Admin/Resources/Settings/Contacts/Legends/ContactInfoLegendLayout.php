<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Contacts\Legends;

use App\Domain\Contact\Models\Contact;
use Orchid\Screen\Layouts\Legend;
use Orchid\Screen\Sight;

final class ContactInfoLegendLayout extends Legend
{
    protected $target = 'contact';

    protected $title = '';

    public function __construct(
        private readonly Contact $contact,
    ) {
        $this->title = __('platform.contacts.blocks.info.title');
    }

    protected function columns(): iterable
    {
        return [

            Sight::make('id', __('platform.contacts.fields.id')),

            Sight::make('region.name', __('platform.contacts.fields.region')),

            Sight::make('phone', __('platform.contacts.fields.phone')),

            Sight::make('email', __('platform.contacts.fields.email')),

            Sight::make('work_schedule', __('platform.contacts.fields.schedule'))
                ->render(fn () => $this->contact->work_schedule->label()),

            Sight::make('offices_count', __('platform.contacts.fields.offices_count'))
                ->render(fn () => $this->contact->offices()->count()),

            Sight::make('created_at', __('platform.common.created_at')),

        ];
    }
}
