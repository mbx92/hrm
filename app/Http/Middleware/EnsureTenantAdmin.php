<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
            UserRole::Manager,
        ], true)) {
            abort(403);
        }

        return $next($request);
    }
}
