<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isHrAdminOrManager($user);
    }

    public function view(User $user, Employee $employee): bool
    {
        if ($this->isHrAdmin($user)) {
            return true;
        }

        if ($user->role === UserRole::Manager && $employee->tenant_id === $user->tenant_id) {
            return true;
        }

        if ($user->role === UserRole::Employee && $employee->user_id === $user->id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $this->isHrAdmin($user);
    }

    public function update(User $user, Employee $employee): bool
    {
        return $this->isHrAdmin($user) && $employee->tenant_id === $user->tenant_id;
    }

    public function delete(User $user, Employee $employee): bool
    {
        return $this->isHrAdmin($user) && $employee->tenant_id === $user->tenant_id;
    }

    public function archive(User $user, Employee $employee): bool
    {
        return $this->isHrAdmin($user) && $employee->tenant_id === $user->tenant_id;
    }

    public function viewSelfService(User $user, Employee $employee): bool
    {
        return $employee->user_id === $user->id;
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
