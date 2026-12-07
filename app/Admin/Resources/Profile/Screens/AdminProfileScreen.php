<?php

declare(strict_types=1);

namespace App\Admin\Resources\Profile\Screens;

use App\Admin\Component\Requests\Admins\UpdateAdminProfileRequest;
use App\Admin\Component\Requests\Admins\ChangeAdminPasswordRequest;
use App\Admin\Component\Actions\Admins\ChangeAdminPasswordAction;
use App\Admin\Component\Actions\Admins\UpdateAdminProfileAction;
use App\Admin\Domain\Admin;
use App\Admin\Resources\Profile\Layouts\AdminEditLayout;
use App\Admin\Resources\Profile\Layouts\AdminPasswordLayout;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Support\Color;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

/**
 * Экран профиля администратора.
 */
final class AdminProfileScreen extends Screen
{
    /**
     * Данные экрана.
     *
     * @return array<string,mixed>
     */
    public function query(): iterable
    {
        /** @var Admin $admin */
        $admin = auth('admin')->user();

        return [
            'admin' => $admin,
        ];
    }

    /**
     * Заголовок.
     */
    public function name(): ?string
    {
        return __('platform.profile.title');
    }

    /**
     * Описание.
     */
    public function description(): ?string
    {
        return __('platform.profile.description');
    }

    /**
     * Кнопки.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make(__('platform.profile.logout'))
                ->novalidate()
                ->icon('bs.box-arrow-left')
                ->route('platform.logout'),
        ];
    }

    /**
     * Layouts.
     */
    public function layout(): iterable
    {
        return [
            Layout::block(AdminEditLayout::class)
                ->title(__('platform.profile.blocks.info.title'))
                ->description(__('platform.profile.blocks.info.description'))
                ->commands(
                    Button::make(__('platform.common.save'))
                        ->type(Color::BASIC())
                        ->icon('bs.check-circle')
                        ->method('save')
                ),

            Layout::block(AdminPasswordLayout::class)
                ->title(__('platform.profile.blocks.password.title'))
                ->description(__('platform.profile.blocks.password.description'))
                ->commands(
                    Button::make(__('platform.profile.change_password'))
                        ->type(Color::BASIC())
                        ->icon('bs.key')
                        ->method('changePassword')
                ),
        ];
    }

    /**
     * Сохранить профиль.
     */
    public function save(
        UpdateAdminProfileRequest $request,
        UpdateAdminProfileAction $action
    ): void {
        /** @var Admin $admin */
        $admin = auth('admin')->user();

        $data = $request->validate([
            'admin.name' => ['required', 'string', 'max:255'],
            'admin.email' => [
                'required',
                'email',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],
        ]);

        $action->run($admin, $data['admin']);

        Toast::info(__('platform.profile.toasts.updated'));
    }

    /**
     * Сменить пароль.
     */
    public function changePassword(
        ChangeAdminPasswordRequest $request,
        ChangeAdminPasswordAction $action
    ): void {
        $request->validate([
            'old_password' => ['required', 'current_password:admin'],
            'password'     => ['required', 'confirmed', 'min:8'],
        ]);

        /** @var Admin $admin */
        $admin = auth('admin')->user();

        $action->run($admin, $request->input('password'));

        Toast::info(__('platform.profile.toasts.password_changed'));
    }
}
