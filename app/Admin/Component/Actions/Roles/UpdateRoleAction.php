<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Roles;

use App\Admin\Domain\Role;
use App\Admin\Component\Services\Permissions\PermissionService;
use Illuminate\Support\Facades\DB;

final class UpdateRoleAction
{
    /**
     * @param Role $role
     * @param array<string,mixed> $data
     * @return Role
     */
    public function run(Role $role, array $data): Role
    {
        return DB::transaction(function () use ($role, $data): Role {
            $roleData = (array) ($data['role'] ?? []);

            $permissions = PermissionService::buildEmptyPermissions(config('platform.menu'), $role->slug);

            if (!empty($data['permissions'])) {
                $permissions = array_replace(
                    $permissions,
                    PermissionService::normalize($data['permissions'])
                );
            }

            $role->update([
                'name'        => (string) $roleData['name'],
                'slug'        => (string) $roleData['slug'],
                'permissions' => $permissions,
            ]);

            return $role->refresh();
        });
    }
}
