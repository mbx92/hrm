<?php

namespace Tests\Feature\Tenant;

use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_only_visible_to_own_tenant(): void
    {
        $tenantA = Tenant::query()->create(['name' => 'A', 'slug' => 'a', 'subdomain' => 'a', 'status' => 'active']);
        $tenantB = Tenant::query()->create(['name' => 'B', 'slug' => 'b', 'subdomain' => 'b', 'status' => 'active']);

        Employee::query()->create([
            'tenant_id' => $tenantA->id, 'employee_code' => 'A-001', 'full_name' => 'Emp A',
            'employment_status' => 'active', 'employment_type' => 'permanent',
        ]);
        Employee::query()->create([
            'tenant_id' => $tenantB->id, 'employee_code' => 'B-001', 'full_name' => 'Emp B',
            'employment_status' => 'active', 'employment_type' => 'permanent',
        ]);

        $adminA = User::factory()->create([
            'tenant_id' => $tenantA->id, 'role' => UserRole::TenantOwner, 'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($adminA)->get('/app/admin/employees');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('tenant/admin/Employees/Index')
            ->has('employees', 1)
            ->where('employees.0.full_name', 'Emp A'));
    }

    public function test_branch_only_visible_to_own_tenant(): void
    {
        $tenantA = Tenant::query()->create(['name' => 'A', 'slug' => 'a', 'subdomain' => 'a', 'status' => 'active']);
        $tenantB = Tenant::query()->create(['name' => 'B', 'slug' => 'b', 'subdomain' => 'b', 'status' => 'active']);

        Branch::query()->create(['tenant_id' => $tenantA->id, 'name' => 'Branch A', 'code' => 'BA']);
        Branch::query()->create(['tenant_id' => $tenantB->id, 'name' => 'Branch B', 'code' => 'BB']);

        $adminA = User::factory()->create([
            'tenant_id' => $tenantA->id, 'role' => UserRole::TenantOwner, 'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($adminA)->get('/app/admin/branches');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('tenant/admin/Branches')
            ->has('branches', 1)
            ->where('branches.0.name', 'Branch A'));
    }

    public function test_department_only_visible_to_own_tenant(): void
    {
        $tenantA = Tenant::query()->create(['name' => 'A', 'slug' => 'a', 'subdomain' => 'a', 'status' => 'active']);
        $tenantB = Tenant::query()->create(['name' => 'B', 'slug' => 'b', 'subdomain' => 'b', 'status' => 'active']);

        Department::query()->create(['tenant_id' => $tenantA->id, 'name' => 'Dept A', 'code' => 'DA']);
        Department::query()->create(['tenant_id' => $tenantB->id, 'name' => 'Dept B', 'code' => 'DB']);

        $adminA = User::factory()->create([
            'tenant_id' => $tenantA->id, 'role' => UserRole::TenantOwner, 'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($adminA)->get('/app/admin/departments');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('tenant/admin/Departments')
            ->has('departments', 1)
            ->where('departments.0.name', 'Dept A'));
    }

    public function test_position_only_visible_to_own_tenant(): void
    {
        $tenantA = Tenant::query()->create(['name' => 'A', 'slug' => 'a', 'subdomain' => 'a', 'status' => 'active']);
        $tenantB = Tenant::query()->create(['name' => 'B', 'slug' => 'b', 'subdomain' => 'b', 'status' => 'active']);

        Position::query()->create(['tenant_id' => $tenantA->id, 'name' => 'Pos A', 'code' => 'PA']);
        Position::query()->create(['tenant_id' => $tenantB->id, 'name' => 'Pos B', 'code' => 'PB']);

        $adminA = User::factory()->create([
            'tenant_id' => $tenantA->id, 'role' => UserRole::TenantOwner, 'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($adminA)->get('/app/admin/positions');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('tenant/admin/Positions')
            ->has('positions', 1)
            ->where('positions.0.name', 'Pos A'));
    }

    public function test_cannot_access_employee_detail_from_other_tenant(): void
    {
        $tenantA = Tenant::query()->create(['name' => 'A', 'slug' => 'a', 'subdomain' => 'a', 'status' => 'active']);
        $tenantB = Tenant::query()->create(['name' => 'B', 'slug' => 'b', 'subdomain' => 'b', 'status' => 'active']);

        $empB = Employee::query()->create([
            'tenant_id' => $tenantB->id, 'employee_code' => 'B-001', 'full_name' => 'Emp B',
            'employment_status' => 'active', 'employment_type' => 'permanent',
        ]);

        $adminA = User::factory()->create([
            'tenant_id' => $tenantA->id, 'role' => UserRole::TenantOwner, 'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($adminA)->get("/app/admin/employees/{$empB->id}");

        $response->assertNotFound();
    }
}
