<?php

declare(strict_types=1);

namespace App\Admin\Resources\Admin\Screens;

use App\Admin\Domain\Admin;
use App\Admin\Component\Actions\Admins\DeleteAdminAction;
use App\Admin\Resources\Admin\Layouts\AdminTableLayout;
use Orchid\Support\Facades\Toast;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Illuminate\Support\Facades\Auth;

/**
 * Список администраторов.
 */
final class AdminListScreen extends Screen
{
    public function name(): ?string
    {
        return __('platform.admins.screens.list.title');
    }

    public function description(): ?string
    {
        return __('platform.admins.screens.list.description');
    }

    /**
     * @return iterable<int,string>
     */
    public function permission(): iterable
    {
        return ['platform.admins.view'];
    }

    /**
     * @return array<string,mixed>
     */
    public function query(): array
    {
        return [
            'admins' => Admin::query()
                ->filters()
                ->orderByDesc('id')
                ->paginate(20),
        ];
    }

    /**
     * @return array<int,mixed>
     */
    public function commandBar(): array
    {
        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        return [
            Link::make(__('platform.admins.actions.create'))
                ->icon('bs.plus')
                ->route('platform.admins.create')
                ->canSee((bool) $admin?->hasAccess('platform.admins.edit')),
        ];
    }

    /**
     * @return array<int,mixed>
     */
    public function layout(): array
    {
        return [
            AdminTableLayout::class,
        ];
    }

    /**
     * Удалить администратора.
     *
     * @param int $admin
     * @return RedirectResponse
     */
    public function remove(int $admin): RedirectResponse
    {
        $adminModel = Admin::query()->findOrFail($admin);

        (new DeleteAdminAction())->run($adminModel);

        Toast::warning(__('platform.admins.toasts.deleted'));

        return redirect()->route('platform.admins');
    }
}
