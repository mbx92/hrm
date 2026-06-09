<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use App\Services\AttendanceService;
use App\Services\LeaveService;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService,
        protected LeaveService $leaveService,
    ) {}

    // Employee self-service: attendance dashboard
    public function index(Request $request): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        $employee = Employee::query()
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $request->user()->id)
            ->active()
            ->first();

        abort_unless($employee, 404);

        $today = now()->setTimezone($tenant->timezone ?? 'Asia/Jakarta');
        $todayRecord = AttendanceRecord::query()
            ->where('employee_id', $employee->id)
            ->where('attendance_date', $today->toDateString())
            ->first();

        $history = AttendanceRecord::query()
            ->where('employee_id', $employee->id)
            ->latest('attendance_date')
            ->limit(30)
            ->get()
            ->map(fn (AttendanceRecord $ar) => [
                'id' => $ar->id,
                'attendance_date' => $ar->attendance_date->format('Y-m-d'),
                'clock_in_at' => $ar->clock_in_at?->format('H:i'),
                'clock_out_at' => $ar->clock_out_at?->format('H:i'),
                'status' => $ar->status,
                'late_minutes' => $ar->late_minutes,
                'source' => $ar->source,
            ]);

        return Inertia::render('tenant/employee/Attendance/Index', [
            'employee' => [
                'id' => $employee->id,
                'employee_code' => $employee->employee_code,
                'full_name' => $employee->full_name,
            ],
            'today' => $todayRecord ? [
                'id' => $todayRecord->id,
                'attendance_date' => $todayRecord->attendance_date->format('Y-m-d'),
                'clock_in_at' => $todayRecord->clock_in_at?->format('H:i'),
                'clock_out_at' => $todayRecord->clock_out_at?->format('H:i'),
                'status' => $todayRecord->status,
                'late_minutes' => $todayRecord->late_minutes,
                'source' => $todayRecord->source,
                'can_check_in' => $todayRecord->clock_in_at === null,
                'can_check_out' => $todayRecord->clock_in_at !== null && $todayRecord->clock_out_at === null,
            ] : [
                'can_check_in' => true,
                'can_check_out' => false,
            ],
            'history' => $history,
        ]);
    }

    public function clockIn(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        $employee = Employee::query()
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $request->user()->id)
            ->active()
            ->first();

        abort_unless($employee, 404);

        try {
            $record = $this->attendanceService->clockIn($employee);

            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'tenant_id' => $tenant->id,
                'action' => 'attendance.clock_in',
                'target_type' => AttendanceRecord::class,
                'target_id' => (string) $record->id,
                'metadata' => [
                    'employee_code' => $employee->employee_code,
                    'status' => $record->status,
                    'late_minutes' => $record->late_minutes,
                ],
                'acted_at' => now(),
            ]);

            return back()->with('success', 'Check-in berhasil dicatat.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function clockOut(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        $employee = Employee::query()
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $request->user()->id)
            ->active()
            ->first();

        abort_unless($employee, 404);

        try {
            $record = $this->attendanceService->clockOut($employee);

            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'tenant_id' => $tenant->id,
                'action' => 'attendance.clock_out',
                'target_type' => AttendanceRecord::class,
                'target_id' => (string) $record->id,
                'metadata' => ['employee_code' => $employee->employee_code],
                'acted_at' => now(),
            ]);

            return back()->with('success', 'Check-out berhasil dicatat.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // Tenant admin: attendance monitor
    public function monitor(Request $request): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
            UserRole::Manager,
        ], true), 403);

        $query = AttendanceRecord::query()
            ->forTenant($tenant->id)
            ->with(['employee.department', 'employee.position', 'shift']);

        // Manager scope: only direct reports
        if ($request->user()->role === UserRole::Manager) {
            $employee = Employee::query()
                ->where('tenant_id', $tenant->id)
                ->where('user_id', $request->user()->id)
                ->first();

            if ($employee) {
                $subordinateIds = Employee::query()
                    ->where('manager_id', $employee->id)
                    ->pluck('id');

                $query->whereIn('employee_id', $subordinateIds);
            } else {
                $query->whereRaw('1 = 0'); // no results if not an employee
            }
        }

        if ($request->filled('date')) {
            $query->forDate($request->input('date'));
        } else {
            $query->forDate(now()->toDateString());
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->byStatus($request->input('status'));
        }

        if ($request->filled('department') && $request->input('department') !== 'all') {
            $deptEmployees = Employee::query()
                ->where('department_id', (int) $request->input('department'))
                ->pluck('id');

            $query->whereIn('employee_id', $deptEmployees);
        }

        return Inertia::render('tenant/admin/Attendance/Index', [
            'records' => $query
                ->latest('clock_in_at')
                ->get()
                ->map(fn (AttendanceRecord $ar) => [
                    'id' => $ar->id,
                    'employee_name' => $ar->employee?->full_name,
                    'employee_code' => $ar->employee?->employee_code,
                    'department_name' => $ar->employee?->department?->name,
                    'position_name' => $ar->employee?->position?->name,
                    'attendance_date' => $ar->attendance_date->format('Y-m-d'),
                    'clock_in_at' => $ar->clock_in_at?->format('Y-m-d H:i'),
                    'clock_out_at' => $ar->clock_out_at?->format('Y-m-d H:i'),
                    'shift_name' => $ar->shift?->name,
                    'status' => $ar->status,
                    'late_minutes' => $ar->late_minutes,
                    'source' => $ar->source,
                    'notes' => $ar->notes,
                    'is_on_leave' => $ar->employee
                        ? $this->leaveService->isOnApprovedLeave($ar->employee, $ar->attendance_date)
                        : false,
                ]),
            'departments' => Department::query()
                ->where('tenant_id', $tenant->id)
                ->where('is_active', true)
                ->get(['id', 'name']),
            'filters' => [
                'date' => $request->input('date', now()->toDateString()),
                'status' => $request->input('status', 'all'),
                'department' => $request->input('department', 'all'),
            ],
        ]);
    }

    public function adjust(Request $request, AttendanceRecord $attendanceRecord): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $attendanceRecord->tenant_id === $tenant->id, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $validated = $request->validate([
            'clock_in_at' => ['nullable', 'date'],
            'clock_out_at' => ['nullable', 'date'],
            'status' => ['nullable', 'string', 'in:present,late,absent,half_day'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->attendanceService->adjustRecord($attendanceRecord, $validated, $request->user()->id);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'attendance.adjusted',
            'target_type' => AttendanceRecord::class,
            'target_id' => (string) $attendanceRecord->id,
            'metadata' => [
                'adjusted_by_user' => $request->user()->name,
                'changes' => $validated,
            ],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Data attendance berhasil disesuaikan.');
    }
}
