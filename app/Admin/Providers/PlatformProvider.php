<?php

declare(strict_types=1);

namespace App\Admin\Providers;

use Orchid\Platform\Dashboard;
use Orchid\Platform\OrchidServiceProvider;
use Orchid\Screen\Actions\Menu;
use Orchid\Platform\ItemPermission;
use Illuminate\Support\Facades\Auth;

final class PlatformProvider extends OrchidServiceProvider
{
    private array $menuItems = [];

    public function boot(Dashboard $dashboard): void
    {
        $dashboard->registerResource('stylesheets', [
            asset('css/quill-dark.css'),
        ]);

        parent::boot($dashboard);

        $this->menuItems = config('platform.menu', []);

        foreach ($this->permissions() as $permission) {
            $dashboard->registerPermissions($permission);
        }
    }

    /**
     * Главное меню
     */
    public function registerMainMenu(): array
    {
        $menus = [];

        foreach ($this->menuItems as $title => $item) {
            $menus[] = $this->buildMenu($title, $item);
        }

        return array_filter($menus);
    }

    /**
     * Регистрация permissions
     */
    public function permissions(): array
    {
        $permissions = [];

        foreach ($this->menuItems as $group => $item) {
            $permissionGroup = ItemPermission::group($group);

            foreach ($item['list'] ?? [] as $child) {
                foreach ($child['permissions'] ?? [] as $permission) {
                    $permissionGroup->addPermission($permission, $permission);
                }
            }

            $permissions[] = $permissionGroup;
        }

        return $permissions;
    }

    /**
     * Построение Menu
     */
    private function buildMenu(string $title, array $item): ?Menu
    {
        $menu = Menu::make(__($title))
            ->icon($item['icon'] ?? null);

        $children = [];

        /** @var Admin $admin */
        $admin = Auth::guard('admin')->user();

        foreach ($item['list'] ?? [] as $name => $child) {
            $childMenu = Menu::make(__($name))
                ->route($child['route'])
                ->permission($child['permissions'])
                ->canSee(
                    $admin?->hasAnyAccess($child['permissions']) ?? false
                );

            $children[] = $childMenu;
        }

        if (empty($children)) {
            return null;
        }

        return $menu->list($children);
    }
}
