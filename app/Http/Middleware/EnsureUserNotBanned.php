<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Domain\Auth\Exceptions\UserBannedException;
use Closure;
use Illuminate\Http\Request;

final class EnsureUserNotBanned
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->is_ban) {
            throw new UserBannedException();
        }

        return $next($request);
    }
}
