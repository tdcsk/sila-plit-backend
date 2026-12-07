<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Admins;

use App\Admin\Domain\Admin;
use App\Admin\Domain\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Создать администратора.
 */
final class CreateAdminAction
{
    /**
     * @param array<string,mixed> $data
     * @return Admin
     */
    public function run(array $data): Admin
    {
        $adminData = (array) ($data['admin'] ?? []);

        return DB::transaction(function () use ($adminData): Admin {
            $password = (string) ($adminData['password'] ?? '');
            $role = Role::findOrFail($adminData['role_id']);

            if ($password === '') {
                throw new RuntimeException(__('platform.admins.errors.password_required'));
            }

            /** @var Admin $admin */
            $admin = Admin::query()->create([
                'name' => (string) ($adminData['name'] ?? ''),
                'email' => (string) ($adminData['email'] ?? ''),
                'password' => Hash::make($password),
                'is_active' => (bool) ($adminData['is_active'] ?? true),
                'permissions' => (array) ($role->permissions ?? []),
            ]);

            $roleId = (array) ($adminData['role_id'] ?? []);

            if ($roleId !== []) {
                $admin->roles()->sync($roleId);
            }

            return $admin;
        });
    }
}
