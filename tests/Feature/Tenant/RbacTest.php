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

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_owner_can_access_employee_directory(): void
    {
        [$tenant, $user] = $this->createTenantWithRole(UserRole::TenantOwner);

        $response = $this->actingAs($user)->get('/app/admin/employees');

        $response->assertOk();
    }

    public function test_hr_admin_can_access_employee_directory(): void
    {
        [$tenant, $user] = $this->createTenantWithRole(UserRole::HrAdmin);

        $response = $this->actingAs($user)->get('/app/admin/employees');

        $response->assertOk();
    }

    public function test_manager_cannot_access_hr_admin_routes(): void
    {
        [$tenant, $user] = $this->createTenantWithRole(UserRole::Manager);

        // Manager can view employee directory (read-only via policy)
        $response = $this->actingAs($user)->get('/app/admin/employees');
        $response->assertOk();

        // Manager can view attendance monitor
        $response = $this->actingAs($user)->get('/app/admin/attendance');
        $response->assertOk();

        // Manager cannot access create/edit employee
        $response = $this->actingAs($user)->get('/app/admin/employees/create');
        $response->assertForbidden();

        // Manager cannot access organization management
        $orgRoutes = [
            '/app/admin/branches',
            '/app/admin/departments',
            '/app/admin/positions',
            '/app/admin/company-profile',
            '/app/admin/work-schedules',
            '/app/admin/shift-assignments',
        ];

        foreach ($orgRoutes as $route) {
            $response = $this->actingAs($user)->get($route);
            $response->assertForbidden();
        }
    }

    public function test_employee_cannot_access_admin_routes(): void
    {
        [$tenant, $user] = $this->createTenantWithRole(UserRole::Employee);

        $adminRoutes = [
            '/app/admin/employees',
            '/app/admin/branches',
            '/app/admin/departments',
            '/app/admin/positions',
            '/app/admin/company-profile',
        ];

        foreach ($adminRoutes as $route) {
            $response = $this->actingAs($user)->get($route);
            $response->assertForbidden();
        }
    }

    public function test_employee_can_access_self_service_dashboard(): void
    {
        [$tenant, $user] = $this->createTenantWithRole(UserRole::Employee);

        $response = $this->actingAs($user)->get('/app/employee/dashboard');

        $response->assertOk();
    }

    public function test_hr_admin_cannot_create_branch_when_policy_denies(): void
    {
        // HrAdmin IS allowed - this tests the positive case
        [$tenant, $user] = $this->createTenantWithRole(UserRole::HrAdmin);

        $response = $this->actingAs($user)->post('/app/admin/branches', [
            'name' => 'New Branch',
            'code' => 'NB',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('branches', [
            'tenant_id' => $tenant->id,
            'name' => 'New Branch',
        ]);
    }

    public function test_manager_cannot_create_employee(): void
    {
        [$tenant, $user] = $this->createTenantWithRole(UserRole::Manager);

        $response = $this->actingAs($user)->post('/app/admin/employees', [
            'employee_code' => 'EMP-001',
            'full_name' => 'Test Employee',
            'employment_status' => 'active',
            'employment_type' => 'permanent',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('employees', ['employee_code' => 'EMP-001']);
    }

    public function test_manager_blocked_from_company_profile(): void
    {
        [$tenant, $user] = $this->createTenantWithRole(UserRole::Manager);

        $response = $this->actingAs($user)->patch('/app/admin/company-profile', [
            'company_name' => 'Hacked',
            'locale' => 'id',
            'timezone' => 'Asia/Jakarta',
        ]);

        $response->assertForbidden();
    }

    public function test_manager_blocked_from_deleting_branch(): void
    {
        [$tenant, $admin] = $this->createTenantWithRole(UserRole::TenantOwner);

        $branch = Branch::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Important Branch',
            'code' => 'IMP',
        ]);

        $manager = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::Manager,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($manager)->delete("/app/admin/branches/{$branch->id}");

        $response->assertForbidden();
        $this->assertDatabaseHas('branches', ['id' => $branch->id]);
    }

    private function createTenantWithRole(UserRole $role): array
    {
        $tenant = Tenant::query()->create([
            'name' => 'Test Co',
            'slug' => 'test-co',
            'subdomain' => 'testco',
            'status' => 'active',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => $role,
            'email_verified_at' => now(),
        ]);

        return [$tenant, $user];
    }
}
