<?php

declare(strict_types=1);

namespace App\Admin\Resources\Settings\Social\Screens;

use App\Admin\Resources\Settings\Social\Layouts\SocialLinkEditLayout;
use App\Admin\Component\Requests\Settings\Social\SocialLinkFormRequest;
use App\Admin\Component\Actions\Settings\Social\CreateSocialLinkAction;
use App\Admin\Component\Actions\Settings\Social\UpdateSocialLinkAction;
use App\Domain\Social\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

/**
 * Создание / редактирование социальной ссылки.
 */
final class SocialLinkEditScreen extends Screen
{
    public function permission(): iterable
    {
        return ['platform.settings.socials.edit'];
    }

    /**
     * Данные экрана.
     */
    public function query(SocialLink $social): array
    {
        return [
            'id' => $social->id,
            'social' => [
                'id'          => $social->id,
                'key'         => $social->key,
                'name'        => $social->name,
                'url'         => $social->url,
                'sort_order'  => $social->sort_order,
                'is_active'   => $social->is_active,
                'image'       => $social->attachment_id
                    ? [$social->attachment_id]
                    : [],
            ],
        ];
    }

    /**
     * Заголовок.
     */
    public function name(): ?string
    {
        $social = request()->route('social');

        return $social instanceof SocialLink
            ? __('platform.socials.screens.edit.title')
            : __('platform.socials.screens.create.title');
    }

    /**
     * Панель действий.
     */
    public function commandBar(): array
    {
        $social = request()->route('social');

        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.settings.socials'),

            Button::make(__('platform.common.save'))
                ->icon('bs.check-circle')
                ->method('save'),
        ];
    }

    /**
     * Layouts.
     */
    public function layout(): array
    {
        return [
            SocialLinkEditLayout::class,
        ];
    }

    /**
     * Сохранение.
     */
    public function save(
        SocialLinkFormRequest $request,
        CreateSocialLinkAction $create,
        UpdateSocialLinkAction $update
    ): RedirectResponse {
        $data = $request->validated();

        $id = (int) data_get($data, 'social.id', 0);

        if ($id > 0) {
            $social = SocialLink::findOrFail($id);
            $update->run($social, $data);
        } else {
            $create->run($data);
        }

        Toast::success(__('platform.socials.toasts.saved'));

        return redirect()->route('platform.settings.socials');
    }
}
