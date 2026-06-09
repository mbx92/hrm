<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class AdminDashboardController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        return to_route('tenant.admin.employees.index');
    }
}
