<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Admins;

use App\Admin\Domain\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

/**
 * Обновить администратора.
 */
final class UpdateAdminAction
{
    /**
     * @param Admin $admin
     * @param array<string,mixed> $data
     * @return Admin
     */
    public function run(Admin $admin, array $data): Admin
    {
        $adminData = (array) ($data['admin'] ?? []);

        return DB::transaction(function () use ($admin, $adminData): Admin {
            $wasActive = (bool) $admin->is_active;

            $update = [
                'name'      => (string) ($adminData['name'] ?? ''),
                'email'     => (string) ($adminData['email'] ?? ''),
                'is_active' => (bool) ($adminData['is_active'] ?? true),
            ];

            $password = (string) ($adminData['password'] ?? '');

            if (!empty($password)) {
                $update['password'] = Hash::make($password);
            }

            if ($wasActive && $update['is_active'] === false) {
                $update['remember_token'] = Str::random(60);
            }

            $admin->update($update);

            if (array_key_exists('role_id', $adminData)) {
                $admin->roles()->sync((array) ($adminData['role_id'] ?? []));
            }

            if ($wasActive && $update['is_active'] === false) {
                Auth::guard('admin')->logout();
                Session::invalidate();
                Session::regenerateToken();
            }

            return $admin->refresh();
        });
    }
}
