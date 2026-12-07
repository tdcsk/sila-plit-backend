<?php

declare(strict_types=1);

namespace App\Admin\Component\Services\Permissions;

final class PermissionService
{
    /**
     * Собрать все permissions из platform.menu
     *
     * @param array $menu
     * @return array<string,bool>
     */
    public static function buildEmptyPermissions(array $menu, ?string $slug = null): array
    {
        $permissions = [];

        foreach ($menu as $item) {
            self::walkMenuItem($item, $permissions);
        }

        $permissions['platform.index'] = true;

        if (!empty($slug)) {
            $permissions["platform.$slug"] = true;
        }

        return $permissions;
    }

    /**
     * @param array<string,mixed> $item
     * @param array<string,bool> $permissions
     */
    private static function walkMenuItem(array $item, array &$permissions): void
    {
        if (!empty($item['route'])) {
            $permissions[$item['route'] . '.view'] = false;
            $permissions[$item['route'] . '.edit'] = false;
        }

        foreach ($item['list'] ?? [] as $child) {
            self::walkMenuItem($child, $permissions);
        }
    }

    /**
     * Нормализация данных из формы (none/view/edit)
     *
     * @param array<string,array<string,bool>> $input
     * @return array<string,bool>
     */
    public static function normalize(array $input): array
    {
        $result = [];

        foreach ($input as $route => $values) {
            $result[$route . '.view'] = !empty($values['view']);
            $result[$route . '.edit'] = !empty($values['edit']);
        }

        return array_replace([
            'platform.index' => true,
            'platform.systems.attachment' => true,
        ], $result);
    }
}
