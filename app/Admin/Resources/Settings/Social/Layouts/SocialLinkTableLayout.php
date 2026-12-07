<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Social\Layouts;

use App\Domain\Social\Models\SocialLink;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;

final class SocialLinkTableLayout extends Table
{
    protected $target = 'socials';

    protected function columns(): iterable
    {
        return [
            TD::make('id', '#'),
            TD::make('image', __('platform.socials.fields.image'))
                ->render(fn (SocialLink $s) =>
                    $s->image
                        ? "<img src='{$s->image}' style='height:24px'>"
                        : '—'
                )
                ->width('80px'),
            TD::make('name', __('platform.socials.fields.name')),
            TD::make('key', __('platform.socials.fields.key')),
            TD::make('url', __('platform.socials.fields.url')),
            TD::make('is_active', __('platform.common.active'))
                ->render(fn (SocialLink $s) =>
                    $s->is_active
                        ? __('platform.common.yes')
                        : __('platform.common.no')
                ),
            TD::make('sort_order', __('platform.common.sort')),

            TD::make(__('platform.common.actions'))
                ->align(TD::ALIGN_RIGHT)
                ->render(fn (SocialLink $social) => DropDown::make()
                    ->icon('bs.three-dots-vertical')
                    ->list([
                        Link::make(__('platform.common.edit'))
                            ->icon('bs.pencil')
                            ->route('platform.settings.socials.edit', $social->id),
                    ])
                ),
        ];
    }
}
