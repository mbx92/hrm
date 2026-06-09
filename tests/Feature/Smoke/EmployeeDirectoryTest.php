<?php

namespace Tests\Feature\Smoke;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_directory_page_loads(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Smoke Co',
            'slug' => 'smoke-co',
            'subdomain' => 'smoke',
            'status' => 'active',
        ]);

        $department = Department::query()->create([
            'tenant_id' => $tenant->id, 'name' => 'Engineering', 'code' => 'ENG',
        ]);

        Employee::query()->create([
            'tenant_id' => $tenant->id,
            'employee_code' => 'EMP-001',
            'full_name' => 'Alice',
            'email' => 'alice@smoke.test',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
            'department_id' => $department->id,
        ]);

        Employee::query()->create([
            'tenant_id' => $tenant->id,
            'employee_code' => 'EMP-002',
            'full_name' => 'Bob',
            'employment_status' => 'active',
            'employment_type' => 'contract',
        ]);

        $admin = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::TenantOwner,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get('/app/admin/employees');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('tenant/admin/Employees/Index')
            ->has('employees', 2)
            ->has('departments')
            ->has('filters'));
    }

    public function test_employee_detail_page_loads_with_subordinates(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Detail Co',
            'slug' => 'detail-co',
            'subdomain' => 'detail',
            'status' => 'active',
        ]);

        $manager = Employee::query()->create([
            'tenant_id' => $tenant->id,
            'employee_code' => 'EMP-MGR',
            'full_name' => 'Manager One',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
        ]);

        Employee::query()->create([
            'tenant_id' => $tenant->id,
            'employee_code' => 'EMP-SUB',
            'full_name' => 'Subordinate One',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
            'manager_id' => $manager->id,
        ]);

        $admin = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::TenantOwner,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get("/app/admin/employees/{$manager->id}");

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('tenant/admin/Employees/Detail')
            ->where('employee.full_name', 'Manager One')
            ->has('employee.subordinates', 1));
    }

    public function test_employee_directory_can_search(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Search Co',
            'slug' => 'search-co',
            'subdomain' => 'search',
            'status' => 'active',
        ]);

        Employee::query()->create([
            'tenant_id' => $tenant->id, 'employee_code' => 'E-001', 'full_name' => 'Zakaria',
            'employment_status' => 'active', 'employment_type' => 'permanent',
        ]);
        Employee::query()->create([
            'tenant_id' => $tenant->id, 'employee_code' => 'E-002', 'full_name' => 'Amara',
            'employment_status' => 'active', 'employment_type' => 'permanent',
        ]);

        $admin = User::factory()->create([
            'tenant_id' => $tenant->id, 'role' => UserRole::TenantOwner, 'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get('/app/admin/employees?search=Zak');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->has('employees', 1)
            ->where('employees.0.full_name', 'Zakaria'));
    }
}
