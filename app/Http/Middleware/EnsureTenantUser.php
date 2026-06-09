<?php

namespace App\Http\Middleware;

use App\Support\Tenancy\CurrentTenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $tenant = app(CurrentTenant::class)->get();

        abort_unless($user && $user->tenant_id, 403);

        if ($tenant && $tenant->id !== $user->tenant_id) {
            abort(404);
        }

        return $next($request);
    }
}
