<?php

declare(strict_types=1);

namespace App\Admin\Component\Actions\Admins;

use App\Admin\Domain\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

/**
 * Удалить администратора.
 */
final class DeleteAdminAction
{
    public function run(Admin $admin): void
    {
        DB::transaction(function () use ($admin): void {
            if (auth('admin')->id() === $admin->id) {
                Auth::guard('admin')->logout();
                Session::invalidate();
                Session::regenerateToken();
            }

            $admin->roles()->detach();
            $admin->delete();
        });
    }
}
