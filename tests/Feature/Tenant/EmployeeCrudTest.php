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

class EmployeeCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_employee(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $department = Department::query()->create(['tenant_id' => $tenant->id, 'name' => 'Engineering', 'code' => 'ENG']);

        $response = $this->actingAs($user)->post('/app/admin/employees', [
            'employee_code' => 'EMP-001',
            'full_name' => 'John Doe',
            'email' => 'john@test.com',
            'phone' => '08123456789',
            'job_title' => 'Software Engineer',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
            'join_date' => '2024-01-01',
            'department_id' => $department->id,
        ]);

        $response->assertRedirect(route('tenant.admin.employees.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('employees', [
            'tenant_id' => $tenant->id,
            'employee_code' => 'EMP-001',
            'full_name' => 'John Doe',
            'email' => 'john@test.com',
            'employment_status' => 'active',
            'department_id' => $department->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'tenant_id' => $tenant->id,
            'action' => 'employee.created',
        ]);
    }

    public function test_admin_can_update_employee(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $employee = Employee::query()->create([
            'tenant_id' => $tenant->id,
            'employee_code' => 'EMP-001',
            'full_name' => 'Old Name',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
        ]);

        $response = $this->actingAs($user)->patch("/app/admin/employees/{$employee->id}", [
            'employee_code' => 'EMP-001',
            'full_name' => 'Updated Name',
            'employment_status' => 'active',
            'employment_type' => 'contract',
        ]);

        $response->assertRedirect(route('tenant.admin.employees.index'));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'full_name' => 'Updated Name',
            'employment_type' => 'contract',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'employee.updated',
        ]);
    }

    public function test_admin_can_archive_employee(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $employee = Employee::query()->create([
            'tenant_id' => $tenant->id,
            'employee_code' => 'EMP-001',
            'full_name' => 'To Archive',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
        ]);

        $response = $this->actingAs($user)->post("/app/admin/employees/{$employee->id}/archive");

        $response->assertRedirect();

        $this->assertNotNull($employee->fresh()->archived_at);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'employee.archived',
        ]);
    }

    public function test_admin_can_unarchive_employee(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $employee = Employee::query()->create([
            'tenant_id' => $tenant->id,
            'employee_code' => 'EMP-001',
            'full_name' => 'Archived Employee',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
            'archived_at' => now(),
        ]);

        $response = $this->actingAs($user)->post("/app/admin/employees/{$employee->id}/unarchive");

        $response->assertRedirect();

        $this->assertNull($employee->fresh()->archived_at);
    }

    public function test_employee_code_unique_per_tenant(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        Employee::query()->create([
            'tenant_id' => $tenant->id,
            'employee_code' => 'EMP-001',
            'full_name' => 'First',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
        ]);

        $response = $this->actingAs($user)->post('/app/admin/employees', [
            'employee_code' => 'EMP-001',
            'full_name' => 'Second',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
        ]);

        $response->assertSessionHasErrors('employee_code');
    }

    private function createTenantWithAdmin(): array
    {
        $tenant = Tenant::query()->create([
            'name' => 'Test Co',
            'slug' => 'test-co',
            'subdomain' => 'testco',
            'status' => 'active',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::TenantOwner,
            'email_verified_at' => now(),
        ]);

        return [$tenant, $user];
    }
}
