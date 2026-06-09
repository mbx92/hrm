<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Support\Tenancy\CurrentTenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenantContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $this->resolveTenant($request);

        if (! $tenant && $request->user()?->tenant) {
            $tenant = $request->user()->tenant;
        }

        app(CurrentTenant::class)->set($tenant);
        $request->attributes->set('tenant', $tenant);

        return $next($request);
    }

    protected function resolveTenant(Request $request): ?Tenant
    {
        $host = $request->getHost();

        if (in_array($host, config('tenancy.central_domains', []), true)) {
            return null;
        }

        $segments = explode('.', $host);
        $subdomain = $segments[0] ?? null;

        if (! $subdomain || in_array($subdomain, config('tenancy.reserved_subdomains', []), true)) {
            return null;
        }

        return Tenant::query()->where('subdomain', $subdomain)->first();
    }
}
