<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\User;

class LeavePolicy
{
    public function manageLeaveTypes(User $user): bool
    {
        return in_array($user->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true);
    }

    public function manageHolidays(User $user): bool
    {
        return in_array($user->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true);
    }

    public function viewAnyBalances(User $user): bool
    {
        return $this->isHrAdminOrManager($user);
    }

    public function viewBalance(User $user, LeaveBalance $balance): bool
    {
        if ($this->isHrAdmin($user) && $balance->tenant_id === $user->tenant_id) {
            return true;
        }

        if ($user->role === UserRole::Manager) {
            $employee = $this->getEmployee($user);
            if ($employee) {
                $subordinateIds = Employee::query()
                    ->where('manager_id', $employee->id)
                    ->pluck('id');

                return $subordinateIds->contains($balance->employee_id);
            }
        }

        if ($user->role === UserRole::Employee) {
            $employee = $this->getEmployee($user);

            return $employee && $balance->employee_id === $employee->id;
        }

        return false;
    }

    public function adjustBalance(User $user, LeaveBalance $balance): bool
    {
        return $this->isHrAdmin($user) && $balance->tenant_id === $user->tenant_id;
    }

    public function viewAnyRequests(User $user): bool
    {
        return $this->isHrAdminOrManager($user);
    }

    public function viewRequest(User $user, LeaveRequest $leaveRequest): bool
    {
        if ($this->isHrAdmin($user) && $leaveRequest->tenant_id === $user->tenant_id) {
            return true;
        }

        if ($user->role === UserRole::Manager) {
            $employee = $this->getEmployee($user);
            if ($employee) {
                $subordinateIds = Employee::query()
                    ->where('manager_id', $employee->id)
                    ->pluck('id');

                return $subordinateIds->contains($leaveRequest->employee_id);
            }
        }

        if ($user->role === UserRole::Employee) {
            $employee = $this->getEmployee($user);

            return $employee && $leaveRequest->employee_id === $employee->id;
        }

        return false;
    }

    public function createRequest(User $user): bool
    {
        return $user->role === UserRole::Employee
            || $user->role === UserRole::Manager
            || $this->isHrAdmin($user);
    }

    public function approveRequest(User $user, LeaveRequest $leaveRequest): bool
    {
        if ($leaveRequest->status !== 'submitted') {
            return false;
        }

        if ($this->isHrAdmin($user) && $leaveRequest->tenant_id === $user->tenant_id) {
            return true;
        }

        if ($user->role === UserRole::Manager) {
            $employee = $this->getEmployee($user);

            return $employee && $leaveRequest->approver_id === $employee->id;
        }

        return false;
    }

    public function cancelRequest(User $user, LeaveRequest $leaveRequest): bool
    {
        if (! $leaveRequest->canBeCancelled()) {
            return false;
        }

        $employee = $this->getEmployee($user);

        return $employee && $leaveRequest->employee_id === $employee->id;
    }

    private function getEmployee(User $user): ?Employee
    {
        return Employee::query()
            ->where('user_id', $user->id)
            ->where('tenant_id', $user->tenant_id)
            ->first();
    }

    private function isHrAdmin(User $user): bool
    {
        return in_array($user->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true);
    }

    private function isHrAdminOrManager(User $user): bool
    {
        return in_array($user->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
            UserRole::Manager,
        ], true);
    }
}
