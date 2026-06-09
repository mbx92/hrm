<?php

namespace Tests\Feature\Tenant;

use App\Enums\UserRole;
use App\Models\CompanyProfile;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_admin_can_view_company_profile(): void
    {
        [$tenant, $user] = $this->createTenantWithUser(UserRole::TenantOwner);

        $response = $this->actingAs($user)->get('/app/admin/company-profile');

        $response->assertOk();
    }

    public function test_tenant_admin_can_update_company_profile(): void
    {
        [$tenant, $user] = $this->createTenantWithUser(UserRole::TenantOwner);

        $response = $this->actingAs($user)->patch('/app/admin/company-profile', [
            'company_name' => 'Updated Company Name',
            'address' => 'Jl. Baru No. 1',
            'phone' => '+6221-9999-8888',
            'email' => 'info@updated.co.id',
            'website' => 'https://updated.co.id',
            'tax_id' => '99.999.999.9-999.999',
            'industry' => 'Fintech',
            'company_size' => '51-200',
            'locale' => 'id',
            'timezone' => 'Asia/Jakarta',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
            'name' => 'Updated Company Name',
        ]);

        $this->assertDatabaseHas('company_profiles', [
            'tenant_id' => $tenant->id,
            'address' => 'Jl. Baru No. 1',
            'industry' => 'Fintech',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'tenant_id' => $tenant->id,
            'action' => 'company_profile.updated',
        ]);
    }

    public function test_manager_cannot_access_company_profile(): void
    {
        [$tenant, $user] = $this->createTenantWithUser(UserRole::Manager);

        $response = $this->actingAs($user)->get('/app/admin/company-profile');

        $response->assertForbidden();
    }

    public function test_employee_cannot_access_company_profile(): void
    {
        [$tenant, $user] = $this->createTenantWithUser(UserRole::Employee);

        $response = $this->actingAs($user)->get('/app/admin/company-profile');

        $response->assertForbidden();
    }

    private function createTenantWithUser(UserRole $role): array
    {
        $tenant = Tenant::query()->create([
            'name' => 'Test Company',
            'slug' => 'test-company',
            'subdomain' => 'test',
            'status' => 'active',
            'locale' => 'id',
            'timezone' => 'Asia/Jakarta',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => $role,
            'email_verified_at' => now(),
        ]);

        return [$tenant, $user];
    }
}
