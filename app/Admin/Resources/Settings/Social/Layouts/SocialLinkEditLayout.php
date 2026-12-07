<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Social\Layouts;

use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;

final class SocialLinkEditLayout extends Rows
{
    public function fields(): array
    {
        return [
            Input::make('social.id')->type('hidden'),

            Input::make('social.key')
                ->title(__('platform.socials.fields.key'))
                ->placeholder(__('platform.socials.placeholders.key'))
                ->help(__('platform.socials.hints.key'))
                ->disabled((bool) $this->query->get('id')),

            Input::make('social.name')
                ->title(__('platform.socials.fields.name'))
                ->placeholder(__('platform.socials.placeholders.name'))
                ->help(__('platform.socials.hints.name'))
                ->required(),

            Input::make('social.url')
                ->title(__('platform.socials.fields.url'))
                ->placeholder(__('platform.socials.placeholders.url'))
                ->help(__('platform.socials.hints.url'))
                ->required(),

            Upload::make('social.image')
                ->title(__('platform.socials.fields.image'))
                ->help(__('platform.socials.hints.image'))
                ->maxFiles(1)
                ->maxFileSize(8)
                ->targetId()
                ->acceptedFiles('image/*')
                ->storage('public'),

            Input::make('social.sort_order')
                ->title(__('platform.common.sort'))
                ->placeholder(__('platform.socials.placeholders.sort_order'))
                ->help(__('platform.socials.hints.sort_order'))
                ->type('number')
                ->min(0),

            Switcher::make('social.is_active')
                ->title(__('platform.common.active'))
                ->help(__('platform.socials.hints.is_active'))
                ->sendTrueOrFalse(),
        ];
    }
}
