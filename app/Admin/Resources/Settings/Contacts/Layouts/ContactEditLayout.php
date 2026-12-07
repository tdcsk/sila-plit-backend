<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Contacts\Layouts;

use App\Domain\Contact\Enums\WorkScheduleEnum;
use App\Domain\Region\Models\Region;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;

final class ContactEditLayout extends Rows
{
    protected function fields(): array
    {
        return [

            Input::make('contact.id')
                ->type('hidden'),

            Select::make('contact.region_id')
                ->title(__('platform.contacts.fields.region'))
                ->placeholder(__('platform.contacts.placeholders.region'))
                ->help(__('platform.contacts.hints.region'))
                ->fromModel(Region::class, 'name')
                ->required(),

            Input::make('contact.phone')
                ->title(__('platform.contacts.fields.phone'))
                ->placeholder(__('platform.contacts.placeholders.phone'))
                ->help(__('platform.contacts.hints.phone'))
                ->required(),

            Input::make('contact.email')
                ->title(__('platform.contacts.fields.email'))
                ->type('email')
                ->placeholder(__('platform.contacts.placeholders.email'))
                ->help(__('platform.contacts.hints.email'))
                ->required(),

            Select::make('contact.work_schedule')
                ->title(__('platform.contacts.fields.schedule'))
                ->placeholder(__('platform.contacts.placeholders.schedule'))
                ->help(__('platform.contacts.hints.schedule'))
                ->options(
                    collect(WorkScheduleEnum::cases())
                        ->mapWithKeys(fn ($case) => [
                            $case->value => $case->label()
                        ])
                        ->toArray()
                )
                ->required(),
        ];
    }
}
