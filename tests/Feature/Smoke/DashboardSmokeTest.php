<?php

namespace Tests\Feature\Smoke;

use App\Enums\UserRole;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_platform_dashboard_loads_for_platform_admin(): void
    {
        $user = User::factory()->platformAdmin()->create([
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/platform/dashboard')
            ->assertOk();
    }

    public function test_tenant_admin_dashboard_loads_for_tenant_owner(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Tenant Admin',
            'slug' => 'tenant-admin',
            'subdomain' => 'tenant-admin',
            'status' => 'active',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::TenantOwner,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('http://tenant-admin.localhost/app/admin/dashboard')
            ->assertRedirect();
    }

    public function test_employee_dashboard_loads_for_employee_user(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Tenant Employee',
            'slug' => 'tenant-employee',
            'subdomain' => 'tenant-employee',
            'status' => 'active',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::Employee,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('http://tenant-employee.localhost/app/employee/dashboard')
            ->assertOk();
    }
}
