<?php

declare(strict_types=1);

namespace App\Admin\Resources\Admin\Screens;

use App\Admin\Component\Actions\Admins\CreateAdminAction;
use App\Admin\Component\Actions\Admins\DeleteAdminAction;
use App\Admin\Component\Actions\Admins\UpdateAdminAction;
use App\Admin\Domain\Admin;
use App\Admin\Component\Requests\Admins\AdminFormRequest;
use App\Admin\Resources\Admin\Layouts\AdminEditLayout;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Toast;

/**
 * Создание/редактирование администратора.
 */
final class AdminEditScreen extends Screen
{
    private ?Admin $admin = null;

    public function name(): ?string
    {
        return $this->admin?->exists
            ? __('platform.admins.screens.edit.title')
            : __('platform.admins.screens.create.title');
    }

    public function description(): ?string
    {
        return $this->admin?->exists
            ? __('platform.admins.screens.edit.description')
            : __('platform.admins.screens.create.description');
    }

    /**
     * @return iterable<int,string>
     */
    public function permission(): iterable
    {
        return ['platform.admins.edit'];
    }

    /**
     * @return array<string,mixed>
     */
    public function query(Admin $admin): array
    {
        $this->admin = $admin->exists ? $admin : null;

        $roleId = $admin->exists
            ? $admin->roles()->pluck('id')->map(static fn ($id) => (int) $id)->all()
            : [];

        return [
            'admin' => array_merge(
                $admin->toArray(),
                [
                    'password' => '',
                    'role_id' => $roleId,
                ]
            ),
        ];
    }

    /**
     * @return array<int,mixed>
     */
    public function commandBar(): array
    {
        return [
            Link::make(__('platform.common.back'))
                ->icon('bs.arrow-left')
                ->route('platform.admins'),

            Button::make(__('platform.common.save'))
                ->icon('bs.check-circle')
                ->method('save'),

            Button::make(__('platform.common.delete'))
                ->icon('bs.trash')
                ->confirm(__('platform.admins.confirm.delete'))
                ->method('remove')
                ->canSee($this->admin !== null),
        ];
    }

    /**
     * @return array<int,mixed>
     */
    public function layout(): array
    {
        return [
            AdminEditLayout::class,
        ];
    }

    public function save(AdminFormRequest $request, Admin $admin): RedirectResponse
    {
        if (!$admin->exists) {
            (new CreateAdminAction())->run($request->validated());
            Toast::success(__('platform.admins.toasts.created'));
        } else {
            (new UpdateAdminAction())->run($admin, $request->validated());
            Toast::info(__('platform.admins.toasts.updated'));
        }

        return redirect()->route('platform.admins');
    }

    public function remove(Admin $admin): RedirectResponse
    {
        (new DeleteAdminAction())->run($admin);

        Toast::warning(__('platform.admins.toasts.deleted'));

        return redirect()->route('platform.admins');
    }
}
