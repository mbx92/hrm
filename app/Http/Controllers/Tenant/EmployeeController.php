<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeController extends Controller
{
    public function index(Request $request): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        Gate::authorize('viewAny', Employee::class);

        $query = Employee::query()
            ->forTenant($tenant->id)
            ->with(['department', 'position', 'branch']);

        if ($request->filled('search')) {
            $query->search($request->input('search'));
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            if ($request->input('status') === 'archived') {
                $query->archived();
            } else {
                $query->active()->byStatus($request->input('status'));
            }
        } else {
            $query->active();
        }

        if ($request->filled('department') && $request->input('department') !== 'all') {
            $query->byDepartment((int) $request->input('department'));
        }

        return Inertia::render('tenant/admin/Employees/Index', [
            'employees' => $query
                ->latest()
                ->get()
                ->map(fn (Employee $e) => [
                    'id' => $e->id,
                    'employee_code' => $e->employee_code,
                    'full_name' => $e->full_name,
                    'email' => $e->email,
                    'phone' => $e->phone,
                    'job_title' => $e->job_title,
                    'employment_status' => $e->employment_status,
                    'employment_type' => $e->employment_type,
                    'department_name' => $e->department?->name,
                    'position_name' => $e->position?->name,
                    'branch_name' => $e->branch?->name,
                    'join_date' => $e->join_date?->format('d M Y'),
                    'is_archived' => $e->is_archived,
                ]),
            'departments' => Department::query()
                ->where('tenant_id', $tenant->id)
                ->where('is_active', true)
                ->get(['id', 'name']),
            'filters' => [
                'search' => $request->input('search', ''),
                'status' => $request->input('status', 'all'),
                'department' => $request->input('department', 'all'),
            ],
        ]);
    }

    public function show(Employee $employee): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $employee->tenant_id === $tenant->id, 404);

        Gate::authorize('view', $employee);

        $employee->load(['branch', 'department', 'position', 'manager', 'subordinates']);
        $subordinates = $employee->subordinates()
            ->active()
            ->get(['id', 'full_name', 'employee_code', 'job_title']);

        return Inertia::render('tenant/admin/Employees/Detail', [
            'employee' => [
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
                'manager_id' => $employee->manager_id,
                'is_archived' => $employee->is_archived,
                'subordinates' => $subordinates->toArray(),
            ],
        ]);
    }

    public function create(): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        Gate::authorize('create', Employee::class);

        return Inertia::render('tenant/admin/Employees/Create', [
            'formOptions' => $this->formOptions($tenant->id),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        Gate::authorize('create', Employee::class);

        $validated = $request->validate([
            'employee_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employees', 'employee_code')->where('tenant_id', $tenant->id),
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'employment_status' => ['required', 'string', 'max:50'],
            'employment_type' => ['required', 'string', 'max:50'],
            'join_date' => ['nullable', 'date'],
            'contract_end_date' => ['nullable', 'date'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
        ]);

        $employee = Employee::query()->create([
            'tenant_id' => $tenant->id,
            ...$validated,
        ]);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'employee.created',
            'target_type' => Employee::class,
            'target_id' => (string) $employee->id,
            'metadata' => ['employee_code' => $employee->employee_code, 'full_name' => $employee->full_name],
            'acted_at' => now(),
        ]);

        return to_route('tenant.admin.employees.index')->with('success', 'Karyawan berhasil dibuat.');
    }

    public function edit(Employee $employee): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $employee->tenant_id === $tenant->id, 404);

        Gate::authorize('update', $employee);

        return Inertia::render('tenant/admin/Employees/Edit', [
            'employee' => [
                'id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'full_name' => $employee->full_name,
                'email' => $employee->email,
                'phone' => $employee->phone,
                'job_title' => $employee->job_title,
                'employment_status' => $employee->employment_status,
                'employment_type' => $employee->employment_type,
                'join_date' => $employee->join_date?->format('Y-m-d'),
                'contract_end_date' => $employee->contract_end_date?->format('Y-m-d'),
                'branch_id' => $employee->branch_id,
                'department_id' => $employee->department_id,
                'position_id' => $employee->position_id,
                'manager_id' => $employee->manager_id,
            ],
            'formOptions' => $this->formOptions($tenant->id, $employee->id),
        ]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $employee->tenant_id === $tenant->id, 404);

        Gate::authorize('update', $employee);

        $validated = $request->validate([
            'employee_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employees', 'employee_code')->where('tenant_id', $tenant->id)->ignore($employee->id),
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'employment_status' => ['required', 'string', 'max:50'],
            'employment_type' => ['required', 'string', 'max:50'],
            'join_date' => ['nullable', 'date'],
            'contract_end_date' => ['nullable', 'date'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
        ]);

        $employee->update($validated);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'employee.updated',
            'target_type' => Employee::class,
            'target_id' => (string) $employee->id,
            'metadata' => ['employee_code' => $employee->employee_code, 'full_name' => $employee->full_name],
            'acted_at' => now(),
        ]);

        return to_route('tenant.admin.employees.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function archive(Employee $employee): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $employee->tenant_id === $tenant->id, 404);

        Gate::authorize('archive', $employee);

        $employee->archive();

        AuditLog::query()->create([
            'actor_id' => request()->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'employee.archived',
            'target_type' => Employee::class,
            'target_id' => (string) $employee->id,
            'metadata' => ['employee_code' => $employee->employee_code, 'full_name' => $employee->full_name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Karyawan berhasil diarsipkan.');
    }

    public function unarchive(Employee $employee): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $employee->tenant_id === $tenant->id, 404);

        Gate::authorize('archive', $employee);

        $employee->unarchive();

        AuditLog::query()->create([
            'actor_id' => request()->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'employee.unarchived',
            'target_type' => Employee::class,
            'target_id' => (string) $employee->id,
            'metadata' => ['employee_code' => $employee->employee_code, 'full_name' => $employee->full_name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Karyawan berhasil diaktifkan kembali.');
    }

    private function formOptions(int $tenantId, ?int $excludeEmployeeId = null): array
    {
        $managerQuery = Employee::query()
            ->forTenant($tenantId)
            ->active()
            ->select('id', 'full_name', 'employee_code');

        if ($excludeEmployeeId) {
            $managerQuery->where('id', '!=', $excludeEmployeeId);
        }

        return [
            'branches' => Branch::query()->where('tenant_id', $tenantId)->get(['id', 'name']),
            'departments' => Department::query()->where('tenant_id', $tenantId)->where('is_active', true)->get(['id', 'name']),
            'positions' => Position::query()->where('tenant_id', $tenantId)->where('is_active', true)->get(['id', 'name']),
            'managers' => $managerQuery->get(),
        ];
    }
}
