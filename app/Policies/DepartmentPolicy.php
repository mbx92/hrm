<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class DepartmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isHrAdmin($user);
    }

    public function view(User $user): bool
    {
        return $this->isHrAdmin($user);
    }

    public function create(User $user): bool
    {
        return $this->isHrAdmin($user);
    }

    public function update(User $user): bool
    {
        return $this->isHrAdmin($user);
    }

    public function delete(User $user): bool
    {
        return $this->isHrAdmin($user);
    }

    private function isHrAdmin(User $user): bool
    {
        return in_array($user->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true);
    }
}
