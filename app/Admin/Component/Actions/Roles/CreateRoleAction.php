<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Roles;

use App\Admin\Domain\Role;
use App\Admin\Component\Services\Permissions\PermissionService;
use Illuminate\Support\Facades\DB;

final class CreateRoleAction
{
    /**
     * @param array<string,mixed> $data
     * @return Role
     */
    public function run(array $data): Role
    {
        return DB::transaction(function () use ($data): Role {
            $roleData = (array) ($data['role'] ?? []);
            $slug = (string) $roleData['slug'];

            $permissions = PermissionService::buildEmptyPermissions(config('platform.menu'), $slug);

            if (!empty($data['permissions'])) {
                $permissions = array_replace(
                    $permissions,
                    PermissionService::normalize($data['permissions'])
                );
            }

            return Role::query()->create([
                'name'        => (string) $roleData['name'],
                'slug'        => $slug,
                'permissions' => $permissions,
            ]);
        });
    }
}
