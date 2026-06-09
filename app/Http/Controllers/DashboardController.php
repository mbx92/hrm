<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isPlatformSuperAdmin()) {
            return to_route('platform.dashboard');
        }

        if ($user->tenant && $user->tenant->subscriptions()->doesntExist() && $user->canAccessTenantAdmin()) {
            return to_route('tenant.admin.billing');
        }

        if ($user->tenant?->status === 'pending_activation') {
            return to_route('tenant.activation.pending');
        }

        if ($user->canAccessTenantAdmin()) {
            return to_route('tenant.admin.dashboard');
        }

        return to_route('tenant.employee.dashboard');
    }
}
