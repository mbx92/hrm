<?php

namespace Tests\Feature\Tenant;

use App\Enums\UserRole;
use App\Models\Position;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PositionCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_position(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $response = $this->actingAs($user)->post('/app/admin/positions', [
            'name' => 'Manager',
            'code' => 'MGR',
            'is_active' => true,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('positions', [
            'tenant_id' => $tenant->id,
            'name' => 'Manager',
            'code' => 'MGR',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'position.created',
        ]);
    }

    public function test_admin_can_update_position(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $position = Position::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Old Position',
            'code' => 'OLD',
        ]);

        $response = $this->actingAs($user)->patch("/app/admin/positions/{$position->id}", [
            'name' => 'Updated Position',
            'code' => 'UPD',
            'is_active' => true,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('positions', [
            'id' => $position->id,
            'name' => 'Updated Position',
        ]);
    }

    public function test_admin_can_toggle_position_active(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $position = Position::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Toggle Pos',
            'code' => 'TOG',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->patch("/app/admin/positions/{$position->id}/toggle-active");

        $response->assertRedirect();

        $this->assertDatabaseHas('positions', [
            'id' => $position->id,
            'is_active' => false,
        ]);
    }

    public function test_admin_can_delete_position(): void
    {
        [$tenant, $user] = $this->createTenantWithAdmin();

        $position = Position::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'To Delete',
            'code' => 'DEL',
        ]);

        $response = $this->actingAs($user)->delete("/app/admin/positions/{$position->id}");

        $response->assertRedirect();

        $this->assertDatabaseMissing('positions', ['id' => $position->id]);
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
