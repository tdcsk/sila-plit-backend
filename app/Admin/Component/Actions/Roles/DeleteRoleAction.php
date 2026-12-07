<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Roles;

use App\Admin\Domain\Admin;
use App\Admin\Domain\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Удаляет роль администратора.
 *
 * ВАЖНО:
 * - Роль связана с администраторами (many-to-many)
 * - Все администраторы с этой ролью будут разлогинены
 * - Связи удаляются корректно
 */
final class DeleteRoleAction
{
    /**
     * @param Role $role
     */
    public function run(Role $role): void
    {
        DB::transaction(function () use ($role): void {

            /** @var \Illuminate\Support\Collection<int,Admin> $admins */
            $admins = $role->admins()->get();

            foreach ($admins as $admin) {
                $admin->update([
                    'remember_token' => Str::random(60),
                ]);
            }

            $role->admins()->detach();
            $role->delete();
        });
    }
}
