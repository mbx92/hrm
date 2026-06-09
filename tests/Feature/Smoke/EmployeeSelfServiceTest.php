<?php

namespace Tests\Feature\Smoke;

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeSelfServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_view_own_profile(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Self Service Co',
            'slug' => 'self-svc',
            'subdomain' => 'selfsvc',
            'status' => 'active',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::Employee,
            'email_verified_at' => now(),
        ]);

        Employee::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'employee_code' => 'EMP-SS-001',
            'full_name' => $user->name,
            'email' => $user->email,
            'phone' => '0812-3456-7890',
            'job_title' => 'Staff Engineer',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
            'join_date' => '2023-05-15',
        ]);

        $response = $this->actingAs($user)->get('/app/employee/dashboard');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('tenant/employee/Dashboard')
            ->where('employee.employee_code', 'EMP-SS-001')
            ->where('employee.job_title', 'Staff Engineer')
            ->where('employee.phone', '0812-3456-7890'));
    }

    public function test_employee_without_employee_record_sees_empty_state(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'No Record Co',
            'slug' => 'no-record',
            'subdomain' => 'norecord',
            'status' => 'active',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::Employee,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/app/employee/dashboard');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('tenant/employee/Dashboard')
            ->where('employee', null));
    }

    public function test_employee_cannot_see_other_employee_data(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Isolation Co',
            'slug' => 'iso',
            'subdomain' => 'iso',
            'status' => 'active',
        ]);

        $userA = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::Employee,
            'email_verified_at' => now(),
        ]);

        $userB = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::Employee,
            'email_verified_at' => now(),
        ]);

        Employee::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $userA->id,
            'employee_code' => 'E-A',
            'full_name' => 'User A',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
        ]);

        $employeeB = Employee::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $userB->id,
            'employee_code' => 'E-B',
            'full_name' => 'User B',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
        ]);

        // User A tries to see User B's admin detail page (should be forbidden)
        $response = $this->actingAs($userA)->get("/app/admin/employees/{$employeeB->id}");

        $response->assertForbidden();
    }

    public function test_employee_dashboard_shows_manager_and_department(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Manager Co',
            'slug' => 'mgr-co',
            'subdomain' => 'mgrco',
            'status' => 'active',
        ]);

        $department = \App\Models\Department::query()->create([
            'tenant_id' => $tenant->id, 'name' => 'Engineering', 'code' => 'ENG',
        ]);

        $position = \App\Models\Position::query()->create([
            'tenant_id' => $tenant->id, 'name' => 'Staff', 'code' => 'STF',
        ]);

        $branch = \App\Models\Branch::query()->create([
            'tenant_id' => $tenant->id, 'name' => 'HQ', 'code' => 'HQ',
        ]);

        $managerEmp = Employee::query()->create([
            'tenant_id' => $tenant->id,
            'employee_code' => 'E-MGR',
            'full_name' => 'The Manager',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::Employee,
            'email_verified_at' => now(),
        ]);

        Employee::query()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'employee_code' => 'E-SUB',
            'full_name' => 'The Subordinate',
            'employment_status' => 'active',
            'employment_type' => 'contract',
            'join_date' => '2024-01-01',
            'contract_end_date' => '2025-12-31',
            'department_id' => $department->id,
            'position_id' => $position->id,
            'branch_id' => $branch->id,
            'manager_id' => $managerEmp->id,
        ]);

        $response = $this->actingAs($user)->get('/app/employee/dashboard');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->where('employee.department_name', 'Engineering')
            ->where('employee.position_name', 'Staff')
            ->where('employee.branch_name', 'HQ')
            ->where('employee.manager_name', 'The Manager'));
    }
}
