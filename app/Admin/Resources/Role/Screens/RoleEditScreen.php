<?php

declare(strict_types=1);

namespace App\Admin\Resources\Role\Screens;

use App\Admin\Domain\Role;
use App\Admin\Component\Actions\Roles\CreateRoleAction;
use App\Admin\Component\Actions\Roles\UpdateRoleAction;
use App\Admin\Component\Actions\Roles\DeleteRoleAction;
use App\Admin\Resources\Role\Layouts\RoleEditLayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

/**
 * Экран создания / редактирования роли администратора.
 *
 * ВАЖНО:
 * - Screen не хранит состояние между запросами
 * - ID роли всегда передаётся через request
 * - Никаких $this->role в save/remove
 */
final class RoleEditScreen extends Screen
{
    public ?Role $role = null;

    /**
     * Права доступа к экрану.
     *
     * @return iterable<int,string>
     */
    public function permission(): iterable
    {
        return ['platform.roles.edit'];
    }

    /**
     * Данные экрана.
     *
     * @param Role $role
     * @return array<string,mixed>
     */
    public function query(Role $role): array
    {
        $this->role = $role;

        return [
            'role'       => $role,
            'menu'       => config('platform.menu'),
            'permission' => $this->normalizePermissions(
                $role->exists ? ($role->getStatusPermission() ?? collect()) : collect()
            ),
        ];
    }

    /**
     * Заголовок экрана.
     */
    public function name(): ?string
    {
        /** @var Role|null $role */
        $role = $this->role;

        return $role && $role->exists
            ? __('platform.roles.screens.edit.title')
            : __('platform.roles.screens.create.title');
    }

    /**
     * Панель действий.
     *
     * @return array<int,mixed>
     */
    public function commandBar(): array
    {
        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.roles'),

            Button::make(__('platform.common.save'))
                ->icon('bs.check-circle')
                ->method('save'),

            Button::make(__('platform.common.delete'))
                ->icon('bs.trash')
                ->method('remove')
                ->confirm(__('platform.roles.confirm.delete_with_admins'))
                ->canSee((bool) $this->role?->exists),
        ];
    }

    /**
     * Layouts экрана.
     *
     * @return array<int,mixed>
     */
    public function layout(): array
    {
        return [
            Layout::block([
                RoleEditLayout::class,
            ])
                ->title(__('platform.roles.blocks.role.title'))
                ->description(__('platform.roles.blocks.role.description')),

            Layout::view('admin.roles.permissions', [
                'menu',
                'permission',
            ]),
        ];
    }

    /**
     * Сохранить роль.
     *
     * @return RedirectResponse
     */
    public function save(): RedirectResponse
    {
        $data = request()->all();
        $roleId = data_get($data, 'role.id');

        if ($roleId) {
            $role = Role::findOrFail((int) $roleId);
            (new UpdateRoleAction())->run($role, $data);
        } else {
            (new CreateRoleAction())->run($data);
        }

        Toast::success(__('platform.roles.toasts.saved'));

        return redirect()->route('platform.roles');
    }

    /**
     * Удалить роль и всех администраторов с этой ролью.
     *
     * @return RedirectResponse
     */
    public function remove(): RedirectResponse
    {
        $roleId = request()->input('role.id');

        if ($roleId) {
            $role = Role::findOrFail((int) $roleId);
            (new DeleteRoleAction())->run($role);

            Toast::warning(__('platform.roles.toasts.deleted'));
        }

        return redirect()->route('platform.roles');
    }

    /**
     * Приводит permissions роли к формату:
     *
     * [
     *   'platform.admins.view' => true,
     *   'platform.admins.edit' => false,
     * ]
     *
     * @param Collection $raw
     * @return array<string,bool>
     */
    private function normalizePermissions(Collection $raw): array
    {
        $result = [];

        foreach ($raw as $group) {
            foreach ($group as $permission) {
                if (
                    isset($permission['slug'], $permission['active'])
                    && is_string($permission['slug'])
                ) {
                    $result[$permission['slug']] = (bool) $permission['active'];
                }
            }
        }

        return $result;
    }
}
