<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Social\Screens;

use App\Domain\Social\Models\SocialLink;
use App\Admin\Component\Actions\Settings\Social\DeleteSocialLinkAction;
use App\Admin\Resources\Settings\Social\Layouts\SocialLinkTableLayout;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;

final class SocialLinkListScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.settings.socials.view'];
    }

    public function name(): ?string
    {
        return __('platform.socials.screens.list.title');
    }

    public function description(): ?string
    {
        return __('platform.socials.screens.list.description');
    }

    public function query(): array
    {
        return [
            'socials' => SocialLink::query()
                ->filters()
                ->orderBy('id')
                ->paginate(),
        ];
    }

    public function commandBar(): array
    {
        return [
            Link::make(__('platform.common.action.create'))
                ->icon('bs.plus')
                ->route('platform.settings.socials.create'),
        ];
    }

    public function layout(): array
    {
        return [
            SocialLinkTableLayout::class,
        ];
    }
}
