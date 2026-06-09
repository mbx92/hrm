<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_user_cannot_access_platform_dashboard(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Tenant Alpha',
            'slug' => 'tenant-alpha',
            'subdomain' => 'tenant-alpha',
            'status' => 'active',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::TenantOwner,
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/platform/dashboard');

        $response->assertForbidden();
    }

    public function test_platform_user_cannot_access_tenant_dashboard(): void
    {
        $user = User::factory()->platformAdmin()->create([
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/app/admin/dashboard');

        $response->assertForbidden();
    }
}
