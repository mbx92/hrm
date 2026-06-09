<?php

namespace Tests\Feature\Tenant;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_department(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $response = $this->actingAs($user)->post('/app/admin/departments', [
            'name' => 'Human Resources',
            'code' => 'HR',
            'description' => 'HR Department',
            'is_active' => true,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('departments', [
            'tenant_id' => $tenant->id,
            'name' => 'Human Resources',
            'code' => 'HR',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'department.created',
        ]);
    }

    public function test_admin_can_update_department(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $department = Department::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Old Dept',
            'code' => 'OLD',
        ]);

        $response = $this->actingAs($user)->patch("/app/admin/departments/{$department->id}", [
            'name' => 'Updated Dept',
            'code' => 'UPD',
            'description' => 'Updated description',
            'is_active' => false,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'Updated Dept',
            'is_active' => false,
        ]);
    }

    public function test_admin_can_toggle_department_active(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $department = Department::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Toggle Dept',
            'code' => 'TOG',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->patch("/app/admin/departments/{$department->id}/toggle-active");

        $response->assertRedirect();

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'is_active' => false,
        ]);
    }

    public function test_admin_can_delete_department(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $department = Department::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'To Delete',
            'code' => 'DEL',
        ]);

        $response = $this->actingAs($user)->delete("/app/admin/departments/{$department->id}");

        $response->assertRedirect();

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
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
