<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveBalanceLedger;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class LeaveService
{
    public function ensureBalance(Employee $employee, LeaveType $leaveType, int $year = null): LeaveBalance
    {
        $year = $year ?? (int) now()->year;

        $balance = LeaveBalance::query()->firstOrCreate(
            [
                'tenant_id' => $employee->tenant_id,
                'employee_id' => $employee->id,
                'leave_type_id' => $leaveType->id,
                'year' => $year,
            ],
            [
                'opening_balance' => $leaveType->default_quota,
                'current_balance' => $leaveType->default_quota,
            ]
        );

        if ($balance->wasRecentlyCreated) {
            LeaveBalanceLedger::query()->create([
                'tenant_id' => $employee->tenant_id,
                'leave_balance_id' => $balance->id,
                'action' => 'opening_balance',
                'amount' => $leaveType->default_quota,
                'balance_after' => $leaveType->default_quota,
                'notes' => "Saldo awal {$leaveType->name} tahun {$year}",
            ]);
        }

        return $balance;
    }

    public function adjustBalance(
        LeaveBalance $balance,
        float $amount,
        int $actorId,
        string $notes = null
    ): LeaveBalance {
        $balance->adjustment += $amount;
        $balance->recalculate();

        LeaveBalanceLedger::query()->create([
            'tenant_id' => $balance->tenant_id,
            'leave_balance_id' => $balance->id,
            'action' => 'adjustment',
            'amount' => $amount,
            'balance_after' => $balance->current_balance,
            'notes' => $notes ?? "Penyesuaian manual sebesar {$amount}",
            'actor_id' => $actorId,
        ]);

        return $balance;
    }

    public function deductBalance(LeaveBalance $balance, float $amount, LeaveRequest $leaveRequest): void
    {
        $balance->used_balance += $amount;
        $balance->recalculate();

        LeaveBalanceLedger::query()->create([
            'tenant_id' => $balance->tenant_id,
            'leave_balance_id' => $balance->id,
            'action' => 'deduction',
            'amount' => $amount,
            'balance_after' => $balance->current_balance,
            'source_type' => LeaveRequest::class,
            'source_id' => (string) $leaveRequest->id,
            'notes' => "Penggunaan cuti: {$leaveRequest->start_date->format('d/m/Y')} - {$leaveRequest->end_date->format('d/m/Y')}",
        ]);
    }

    public function restoreBalance(LeaveBalance $balance, float $amount, LeaveRequest $leaveRequest): void
    {
        $balance->used_balance -= $amount;
        $balance->recalculate();

        LeaveBalanceLedger::query()->create([
            'tenant_id' => $balance->tenant_id,
            'leave_balance_id' => $balance->id,
            'action' => 'adjustment',
            'amount' => $amount,
            'balance_after' => $balance->current_balance,
            'source_type' => LeaveRequest::class,
            'source_id' => (string) $leaveRequest->id,
            'notes' => "Pengembalian saldo (cuti dibatalkan/ditolak)",
        ]);
    }

    public function checkSufficientBalance(
        Employee $employee,
        LeaveType $leaveType,
        float $requestedDays,
        int $year = null
    ): bool {
        $year = $year ?? (int) now()->year;
        $balance = $this->ensureBalance($employee, $leaveType, $year);

        return $balance->current_balance >= $requestedDays;
    }

    public function calculateBusinessDays(CarbonInterface $start, CarbonInterface $end): float
    {
        $totalDays = $start->diffInDaysFiltered(function (CarbonInterface $date) {
            return ! $date->isWeekend();
        }, $end);

        return $totalDays + 1; // inclusive
    }

    public function submitLeaveRequest(LeaveRequest $leaveRequest, Employee $employee, LeaveType $leaveType): LeaveRequest
    {
        $totalDays = $this->calculateBusinessDays($leaveRequest->start_date, $leaveRequest->end_date);

        if (! $this->checkSufficientBalance($employee, $leaveType, $totalDays)) {
            throw new \RuntimeException('Saldo cuti tidak mencukupi untuk permintaan ini.');
        }

        $leaveRequest->total_days = $totalDays;

        // Set approver: use employee's manager, fallback to HR admin / tenant owner
        $approver = $employee->manager;
        if (! $approver) {
            $approver = Employee::query()
                ->where('tenant_id', $employee->tenant_id)
                ->whereHas('user', function ($q) {
                    $q->whereIn('role', ['tenant_owner', 'hr_admin']);
                })
                ->active()
                ->first();
        }
        $leaveRequest->approver_id = $approver?->id;
        $leaveRequest->submit();

        return $leaveRequest;
    }

    public function approveLeaveRequest(LeaveRequest $leaveRequest, string $reviewNote = null): void
    {
        $leaveRequest->approve($reviewNote);

        $balance = $this->ensureBalance(
            $leaveRequest->employee,
            $leaveRequest->leaveType,
            (int) $leaveRequest->start_date->year
        );

        $this->deductBalance($balance, $leaveRequest->total_days, $leaveRequest);
    }

    public function rejectLeaveRequest(LeaveRequest $leaveRequest, string $reviewNote): void
    {
        $leaveRequest->reject($reviewNote);
    }

    public function cancelLeaveRequest(LeaveRequest $leaveRequest): void
    {
        if (! $leaveRequest->canBeCancelled()) {
            throw new \RuntimeException('Permintaan cuti tidak dapat dibatalkan.');
        }

        // Restore balance if was approved
        if ($leaveRequest->status === 'approved') {
            $balance = $this->ensureBalance(
                $leaveRequest->employee,
                $leaveRequest->leaveType,
                (int) $leaveRequest->start_date->year
            );

            $this->restoreBalance($balance, $leaveRequest->total_days, $leaveRequest);
        }

        $leaveRequest->cancel();
    }

    public function resolveApprover(Employee $employee): ?Employee
    {
        return $employee->manager;
    }

    public function isOnApprovedLeave(Employee $employee, CarbonInterface $date): bool
    {
        return LeaveRequest::query()
            ->where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where('start_date', '<=', $date->toDateString())
            ->where('end_date', '>=', $date->toDateString())
            ->exists();
    }
}
