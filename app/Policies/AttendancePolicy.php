<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\User;

class AttendancePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isHrAdminOrManager($user);
    }

    public function view(User $user, AttendanceRecord $record): bool
    {
        if ($this->isHrAdmin($user) && $record->tenant_id === $user->tenant_id) {
            return true;
        }

        if ($user->role === UserRole::Manager) {
            $employee = Employee::query()
                ->where('user_id', $user->id)
                ->where('tenant_id', $user->tenant_id)
                ->first();

            if ($employee) {
                $subordinateIds = Employee::query()
                    ->where('manager_id', $employee->id)
                    ->pluck('id');

                return $subordinateIds->contains($record->employee_id);
            }
        }

        if ($user->role === UserRole::Employee) {
            $employee = Employee::query()
                ->where('user_id', $user->id)
                ->where('tenant_id', $user->tenant_id)
                ->first();

            return $employee && $record->employee_id === $employee->id;
        }

        return false;
    }

    public function adjust(User $user, AttendanceRecord $record): bool
    {
        return $this->isHrAdmin($user) && $record->tenant_id === $user->tenant_id;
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
