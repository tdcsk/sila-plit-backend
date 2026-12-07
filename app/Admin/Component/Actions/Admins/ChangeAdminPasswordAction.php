<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Admins;

use App\Admin\Domain\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

final class ChangeAdminPasswordAction
{
    public function run(Admin $admin, string $password): Admin
    {
        return DB::transaction(function () use ($admin, $password): Admin {
            if (!empty($password)) {
                $admin->password = Hash::make($password);
                $admin->save();
            }

            return $admin->refresh();
        });
    }
}
