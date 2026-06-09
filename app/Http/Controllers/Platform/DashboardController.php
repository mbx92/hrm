<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Tenant;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('platform/Dashboard', [
            'stats' => [
                'tenants' => Tenant::query()->count(),
                'pendingTenants' => Tenant::query()->where('status', 'pending_activation')->count(),
                'activeTenants' => Tenant::query()->where('status', 'active')->count(),
                'pendingInvoices' => Invoice::query()->where('status', 'pending_payment')->count(),
            ],
        ]);
    }
}
