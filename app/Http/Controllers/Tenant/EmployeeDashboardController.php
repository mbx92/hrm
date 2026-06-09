<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeDashboardController extends Controller
{
    public function __invoke(): Response
    {
        $user = request()->user();
        $tenant = app(CurrentTenant::class)->get();

        $employee = Employee::query()
            ->where('user_id', $user->id)
            ->where('tenant_id', $tenant?->id)
            ->with(['branch', 'department', 'position', 'manager'])
            ->first();

        if ($employee) {
            Gate::authorize('viewSelfService', $employee);
        }

        return Inertia::render('tenant/employee/Dashboard', [
            'tenantName' => $tenant?->name,
            'employee' => $employee ? [
                'id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'full_name' => $employee->full_name,
                'email' => $employee->email,
                'phone' => $employee->phone,
                'job_title' => $employee->job_title,
                'employment_status' => $employee->employment_status,
                'employment_type' => $employee->employment_type,
                'join_date' => $employee->join_date?->format('d M Y'),
                'contract_end_date' => $employee->contract_end_date?->format('d M Y'),
                'branch_name' => $employee->branch?->name,
                'department_name' => $employee->department?->name,
                'position_name' => $employee->position?->name,
                'manager_name' => $employee->manager?->full_name,
            ] : null,
        ]);
    }
}
