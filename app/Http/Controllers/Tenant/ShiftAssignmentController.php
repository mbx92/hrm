<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\ShiftAssignment;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShiftAssignmentController extends Controller
{
    public function index(Request $request): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        return Inertia::render('tenant/admin/ShiftAssignments/Index', [
            'assignments' => ShiftAssignment::query()
                ->where('tenant_id', $tenant->id)
                ->with(['employee', 'shift'])
                ->latest('effective_start_date')
                ->get()
                ->map(fn (ShiftAssignment $sa) => [
                    'id' => $sa->id,
                    'employee_id' => $sa->employee_id,
                    'employee_name' => $sa->employee?->full_name,
                    'employee_code' => $sa->employee?->employee_code,
                    'shift_id' => $sa->shift_id,
                    'shift_name' => $sa->shift?->name,
                    'effective_start_date' => $sa->effective_start_date?->format('Y-m-d'),
                    'effective_end_date' => $sa->effective_end_date?->format('Y-m-d'),
                    'is_primary' => $sa->is_primary,
                ]),
            'employees' => Employee::query()
                ->forTenant($tenant->id)
                ->active()
                ->get(['id', 'full_name', 'employee_code']),
            'shifts' => Shift::query()
                ->where('tenant_id', $tenant->id)
                ->where('is_active', true)
                ->get(['id', 'name', 'start_time', 'end_time']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'shift_id' => ['required', 'integer', 'exists:shifts,id'],
            'effective_start_date' => ['required', 'date'],
            'effective_end_date' => ['nullable', 'date', 'after_or_equal:effective_start_date'],
            'is_primary' => ['boolean'],
        ]);

        $employee = Employee::query()->findOrFail($validated['employee_id']);
        abort_unless($employee->tenant_id === $tenant->id, 404);

        $shift = Shift::query()->findOrFail($validated['shift_id']);
        abort_unless($shift->tenant_id === $tenant->id, 404);

        if (! empty($validated['is_primary'])) {
            ShiftAssignment::query()
                ->where('employee_id', $validated['employee_id'])
                ->where('is_primary', true)
                ->update(['is_primary' => false]);
        }

        $assignment = ShiftAssignment::query()->create([
            'tenant_id' => $tenant->id,
            ...$validated,
        ]);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'shift_assignment.created',
            'target_type' => ShiftAssignment::class,
            'target_id' => (string) $assignment->id,
            'metadata' => [
                'employee_name' => $employee->full_name,
                'shift_name' => $shift->name,
            ],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Shift berhasil ditetapkan ke karyawan.');
    }

    public function update(Request $request, ShiftAssignment $shiftAssignment): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $shiftAssignment->tenant_id === $tenant->id, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $validated = $request->validate([
            'shift_id' => ['required', 'integer', 'exists:shifts,id'],
            'effective_start_date' => ['required', 'date'],
            'effective_end_date' => ['nullable', 'date', 'after_or_equal:effective_start_date'],
            'is_primary' => ['boolean'],
        ]);

        if (! empty($validated['is_primary'])) {
            ShiftAssignment::query()
                ->where('employee_id', $shiftAssignment->employee_id)
                ->where('id', '!=', $shiftAssignment->id)
                ->where('is_primary', true)
                ->update(['is_primary' => false]);
        }

        $shiftAssignment->update($validated);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'shift_assignment.updated',
            'target_type' => ShiftAssignment::class,
            'target_id' => (string) $shiftAssignment->id,
            'metadata' => ['shift_id' => $validated['shift_id']],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Penugasan shift berhasil diperbarui.');
    }

    public function destroy(Request $request, ShiftAssignment $shiftAssignment): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $shiftAssignment->tenant_id === $tenant->id, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'shift_assignment.deleted',
            'target_type' => ShiftAssignment::class,
            'target_id' => (string) $shiftAssignment->id,
            'metadata' => [],
            'acted_at' => now(),
        ]);

        $shiftAssignment->delete();

        return back()->with('success', 'Penugasan shift berhasil dihapus.');
    }
}
