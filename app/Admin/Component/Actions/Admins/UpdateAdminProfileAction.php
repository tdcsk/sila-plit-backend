<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Admins;

use App\Admin\Domain\Admin;
use Illuminate\Support\Facades\DB;

/**
 * Обновить администратора.
 */
final class UpdateAdminProfileAction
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
            $update = [
                'name'      => (string) ($adminData['name'] ?? ''),
                'email'     => (string) ($adminData['email'] ?? ''),
            ];

            $admin->update($update);

            return $admin->refresh();
        });
    }
}
