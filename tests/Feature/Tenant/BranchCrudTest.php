<?php

namespace Tests\Feature\Tenant;

use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BranchCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_branch(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $response = $this->actingAs($user)->post('/app/admin/branches', [
            'name' => 'Cabang Jakarta',
            'code' => 'JKT',
            'address' => 'Jl. Sudirman No. 1',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('branches', [
            'tenant_id' => $tenant->id,
            'name' => 'Cabang Jakarta',
            'code' => 'JKT',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'tenant_id' => $tenant->id,
            'action' => 'branch.created',
        ]);
    }

    public function test_admin_can_update_branch(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $branch = Branch::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Old Name',
            'code' => 'OLD',
        ]);

        $response = $this->actingAs($user)->patch("/app/admin/branches/{$branch->id}", [
            'name' => 'Updated Branch',
            'code' => 'UPD',
            'address' => 'Updated Address',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('branches', [
            'id' => $branch->id,
            'name' => 'Updated Branch',
            'code' => 'UPD',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'branch.updated',
        ]);
    }

    public function test_admin_can_delete_branch(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $branch = Branch::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'To Delete',
            'code' => 'DEL',
        ]);

        $response = $this->actingAs($user)->delete("/app/admin/branches/{$branch->id}");

        $response->assertRedirect();

        $this->assertDatabaseMissing('branches', ['id' => $branch->id]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'branch.deleted',
        ]);
    }

    public function test_admin_can_view_branches(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        Branch::query()->create(['tenant_id' => $tenant->id, 'name' => 'Branch A', 'code' => 'A']);
        Branch::query()->create(['tenant_id' => $tenant->id, 'name' => 'Branch B', 'code' => 'B']);

        $response = $this->actingAs($user)->get('/app/admin/branches');

        $response->assertOk();
    }

    public function test_cannot_delete_branch_from_other_tenant(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $otherTenant = Tenant::query()->create([
            'name' => 'Other',
            'slug' => 'other',
            'subdomain' => 'other',
            'status' => 'active',
        ]);

        $otherBranch = Branch::query()->create([
            'tenant_id' => $otherTenant->id,
            'name' => 'Other Branch',
            'code' => 'OTH',
        ]);

        $response = $this->actingAs($user)->delete("/app/admin/branches/{$otherBranch->id}");

        $response->assertNotFound();
        $this->assertDatabaseHas('branches', ['id' => $otherBranch->id]);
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
