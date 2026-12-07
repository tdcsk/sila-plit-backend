<?php

declare(strict_types=1);

namespace App\Admin\Resources\Role\Screens;

use App\Admin\Domain\Role;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use App\Admin\Resources\Role\Layouts\RoleTableLayout;
use Illuminate\Support\Facades\Auth;

/**
 * Экран списка ролей администраторов.
 */
final class RoleListScreen extends Screen
{
    /**
     * Заголовок.
     */
    public function name(): ?string
    {
        return __('platform.roles.screens.list.title');
    }

    /**
     * Описание.
     */
    public function description(): ?string
    {
        return __('platform.roles.screens.list.description');
    }

    /**
     * Права доступа.
     *
     * @return iterable<int,string>
     */
    public function permission(): iterable
    {
        return ['platform.roles.view'];
    }

    /**
     * Данные экрана.
     *
     * @return array<string,mixed>
     */
    public function query(): array
    {
        return [
            'roles' => Role::query()
                ->filters()
                ->orderBy('id')
                ->paginate(),
        ];
    }

    /**
     * Командная панель.
     *
     * @return array<int,mixed>
     */
    public function commandBar(): array
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        return [
            Link::make(__('platform.roles.actions.create'))
                ->icon('bs.plus')
                ->route('platform.roles.create')
                ->canSee((bool) $admin?->hasAccess('platform.roles.edit')),
        ];
    }

    /**
     * Layouts.
     *
     * @return array<int,mixed>
     */
    public function layout(): array
    {
        return [
            RoleTableLayout::class,
        ];
    }
}
