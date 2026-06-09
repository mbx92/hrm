<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Jobs\LeaveNotificationJob;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Services\LeaveService;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LeaveController extends Controller
{
    public function __construct(
        protected LeaveService $leaveService,
    ) {}

    // ======= Employee Self-Service =======

    public function employeeBalance(Request $request): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        $employee = Employee::query()
            ->where('user_id', $request->user()->id)
            ->where('tenant_id', $tenant->id)
            ->first();
        abort_unless($employee, 404);

        $year = $request->integer('year', (int) now()->year);

        $leaveTypes = LeaveType::query()
            ->forTenant($tenant->id)
            ->active()
            ->applicableFor($employee->gender ?? 'male')
            ->get();

        $balances = [];
        foreach ($leaveTypes as $leaveType) {
            $balance = $this->leaveService->ensureBalance($employee, $leaveType, $year);
            $balances[] = [
                'id' => $balance->id,
                'leave_type_name' => $leaveType->name,
                'leave_type_code' => $leaveType->code,
                'is_paid' => $leaveType->is_paid,
                'opening_balance' => $balance->opening_balance,
                'used_balance' => $balance->used_balance,
                'adjustment' => $balance->adjustment,
                'carried_forward' => $balance->carried_forward,
                'current_balance' => $balance->current_balance,
                'default_quota' => $leaveType->default_quota,
            ];
        }

        return Inertia::render('tenant/employee/Leave/Balance', [
            'balances' => $balances,
            'currentYear' => $year,
        ]);
    }

    public function employeeHistory(Request $request): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        $employee = Employee::query()
            ->where('user_id', $request->user()->id)
            ->where('tenant_id', $tenant->id)
            ->first();
        abort_unless($employee, 404);

        $requests = LeaveRequest::query()
            ->forTenant($tenant->id)
            ->forEmployee($employee->id)
            ->with(['leaveType', 'approver'])
            ->latest()
            ->get()
            ->map(fn (LeaveRequest $lr) => $this->formatLeaveRequest($lr));

        $leaveTypes = LeaveType::query()
            ->forTenant($tenant->id)
            ->active()
            ->applicableFor($employee->gender ?? 'male')
            ->get()
            ->map(fn (LeaveType $lt) => [
                'id' => $lt->id,
                'name' => $lt->name,
                'code' => $lt->code,
                'is_paid' => $lt->is_paid,
            ]);

        return Inertia::render('tenant/employee/Leave/History', [
            'requests' => $requests,
            'leaveTypes' => $leaveTypes,
        ]);
    }

    public function storeRequest(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        $employee = Employee::query()
            ->where('user_id', $request->user()->id)
            ->where('tenant_id', $tenant->id)
            ->first();
        abort_unless($employee, 404);

        $validated = $request->validate([
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $leaveType = LeaveType::query()
            ->forTenant($tenant->id)
            ->where('id', $validated['leave_type_id'])
            ->firstOrFail();

        try {
            $leaveRequest = LeaveRequest::query()->create([
                'tenant_id' => $tenant->id,
                'employee_id' => $employee->id,
                'leave_type_id' => $leaveType->id,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'reason' => $validated['reason'] ?? null,
                'status' => 'draft',
            ]);

            $this->leaveService->submitLeaveRequest($leaveRequest, $employee, $leaveType);

            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'tenant_id' => $tenant->id,
                'action' => 'leave_request.submitted',
                'target_type' => LeaveRequest::class,
                'target_id' => (string) $leaveRequest->id,
                'metadata' => [
                    'employee_name' => $employee->full_name,
                    'leave_type' => $leaveType->name,
                    'start_date' => $leaveRequest->start_date->format('Y-m-d'),
                    'end_date' => $leaveRequest->end_date->format('Y-m-d'),
                    'total_days' => $leaveRequest->total_days,
                ],
                'acted_at' => now(),
            ]);

            LeaveNotificationJob::dispatch($leaveRequest, 'submitted');

            return back()->with('success', 'Permintaan cuti berhasil diajukan.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancelRequest(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $leaveRequest->tenant_id === $tenant->id, 404);

        $employee = Employee::query()
            ->where('user_id', $request->user()->id)
            ->where('tenant_id', $tenant->id)
            ->first();
        abort_unless($employee, 404);
        abort_unless($leaveRequest->employee_id === $employee->id, 403);

        try {
            $this->leaveService->cancelLeaveRequest($leaveRequest);

            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'tenant_id' => $tenant->id,
                'action' => 'leave_request.cancelled',
                'target_type' => LeaveRequest::class,
                'target_id' => (string) $leaveRequest->id,
                'metadata' => [
                    'employee_name' => $employee->full_name,
                ],
                'acted_at' => now(),
            ]);

            LeaveNotificationJob::dispatch($leaveRequest, 'cancelled');

            return back()->with('success', 'Permintaan cuti berhasil dibatalkan.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // ======= Manager Inbox =======

    public function managerInbox(Request $request): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
            UserRole::Manager,
        ], true), 403);

        $employee = Employee::query()
            ->where('user_id', $request->user()->id)
            ->where('tenant_id', $tenant->id)
            ->first();

        $query = LeaveRequest::query()
            ->forTenant($tenant->id)
            ->with(['employee', 'leaveType', 'approver'])
            ->latest();

        // Manager sees only direct reports; HR/admin sees all
        if ($request->user()->role === UserRole::Manager && $employee) {
            $subordinateIds = Employee::query()
                ->where('manager_id', $employee->id)
                ->pluck('id');

            $query->whereIn('employee_id', $subordinateIds);
        }

        $requests = $query->get()->map(fn (LeaveRequest $lr) => $this->formatLeaveRequest($lr));

        return Inertia::render('tenant/admin/Leave/Inbox', [
            'requests' => $requests,
            'isHrAdmin' => in_array($request->user()->role, [
                UserRole::TenantOwner,
                UserRole::HrAdmin,
            ], true),
        ]);
    }

    public function approveRequest(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $leaveRequest->tenant_id === $tenant->id, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
            UserRole::Manager,
        ], true), 403);

        if ($leaveRequest->status !== 'submitted') {
            return back()->with('error', 'Permintaan ini sudah tidak dapat diproses.');
        }

        $reviewNote = $request->input('review_note');

        $this->leaveService->approveLeaveRequest($leaveRequest, $reviewNote);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'leave_request.approved',
            'target_type' => LeaveRequest::class,
            'target_id' => (string) $leaveRequest->id,
            'metadata' => [
                'employee_name' => $leaveRequest->employee->full_name,
                'leave_type' => $leaveRequest->leaveType->name,
                'total_days' => $leaveRequest->total_days,
            ],
            'acted_at' => now(),
        ]);

        LeaveNotificationJob::dispatch($leaveRequest, 'approved');

        return back()->with('success', 'Permintaan cuti berhasil disetujui.');
    }

    public function rejectRequest(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $leaveRequest->tenant_id === $tenant->id, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
            UserRole::Manager,
        ], true), 403);

        if ($leaveRequest->status !== 'submitted') {
            return back()->with('error', 'Permintaan ini sudah tidak dapat diproses.');
        }

        $validated = $request->validate([
            'review_note' => ['required', 'string', 'max:1000'],
        ]);

        $this->leaveService->rejectLeaveRequest($leaveRequest, $validated['review_note']);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'leave_request.rejected',
            'target_type' => LeaveRequest::class,
            'target_id' => (string) $leaveRequest->id,
            'metadata' => [
                'employee_name' => $leaveRequest->employee->full_name,
                'leave_type' => $leaveRequest->leaveType->name,
                'review_note' => $leaveRequest->review_note,
            ],
            'acted_at' => now(),
        ]);

        LeaveNotificationJob::dispatch($leaveRequest, 'rejected');

        return back()->with('success', 'Permintaan cuti berhasil ditolak.');
    }

    // ======= HR Admin: Balance Adjustment =======

    public function balanceList(Request $request): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $year = $request->integer('year', (int) now()->year);
        $employeeId = $request->integer('employee_id');

        $query = LeaveBalance::query()
            ->forTenant($tenant->id)
            ->forYear($year)
            ->with(['employee', 'leaveType']);

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        $balances = $query->get()->map(fn (LeaveBalance $lb) => [
            'id' => $lb->id,
            'employee_id' => $lb->employee_id,
            'employee_name' => $lb->employee->full_name,
            'leave_type_id' => $lb->leave_type_id,
            'leave_type_name' => $lb->leaveType->name,
            'opening_balance' => $lb->opening_balance,
            'used_balance' => $lb->used_balance,
            'adjustment' => $lb->adjustment,
            'carried_forward' => $lb->carried_forward,
            'current_balance' => $lb->current_balance,
        ]);

        $employees = Employee::query()
            ->forTenant($tenant->id)
            ->active()
            ->get()
            ->map(fn (Employee $e) => [
                'id' => $e->id,
                'full_name' => $e->full_name,
                'employee_code' => $e->employee_code,
            ]);

        $leaveTypes = LeaveType::query()
            ->forTenant($tenant->id)
            ->active()
            ->get()
            ->map(fn (LeaveType $lt) => [
                'id' => $lt->id,
                'name' => $lt->name,
            ]);

        return Inertia::render('tenant/admin/Leave/Balances', [
            'balances' => $balances,
            'employees' => $employees,
            'leaveTypes' => $leaveTypes,
            'currentYear' => $year,
            'filters' => ['employee_id' => $employeeId],
        ]);
    }

    public function adjustBalance(Request $request, LeaveBalance $balance): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $balance->tenant_id === $tenant->id, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $validated = $request->validate([
            'amount' => ['required', 'numeric'],
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $this->leaveService->adjustBalance(
            $balance,
            (float) $validated['amount'],
            $request->user()->id,
            $validated['notes'],
        );

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'leave_balance.adjusted',
            'target_type' => LeaveBalance::class,
            'target_id' => (string) $balance->id,
            'metadata' => [
                'employee_name' => $balance->employee->full_name,
                'leave_type' => $balance->leaveType->name,
                'amount' => $validated['amount'],
                'notes' => $validated['notes'],
            ],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Saldo cuti berhasil disesuaikan.');
    }

    private function formatLeaveRequest(LeaveRequest $lr): array
    {
        return [
            'id' => $lr->id,
            'employee_id' => $lr->employee_id,
            'employee_name' => $lr->employee->full_name ?? '',
            'leave_type_id' => $lr->leave_type_id,
            'leave_type_name' => $lr->leaveType->name ?? '',
            'start_date' => $lr->start_date->format('Y-m-d'),
            'end_date' => $lr->end_date->format('Y-m-d'),
            'total_days' => $lr->total_days,
            'status' => $lr->status,
            'reason' => $lr->reason,
            'review_note' => $lr->review_note,
            'approver_name' => $lr->approver->full_name ?? '-',
            'submitted_at' => $lr->submitted_at?->toISOString(),
            'approved_at' => $lr->approved_at?->toISOString(),
            'rejected_at' => $lr->rejected_at?->toISOString(),
            'cancelled_at' => $lr->cancelled_at?->toISOString(),
            'can_cancel' => $lr->canBeCancelled(),
        ];
    }
}
