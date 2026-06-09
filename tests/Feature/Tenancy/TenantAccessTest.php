<?php

namespace Tests\Feature\Tenancy;

use App\Enums\UserRole;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_user_cannot_access_another_tenant_context(): void
    {
        $tenantA = Tenant::query()->create([
            'name' => 'Tenant A',
            'slug' => 'tenant-a',
            'subdomain' => 'tenant-a',
        ]);

        $tenantB = Tenant::query()->create([
            'name' => 'Tenant B',
            'slug' => 'tenant-b',
            'subdomain' => 'tenant-b',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenantA->id,
            'role' => UserRole::TenantOwner,
            'email_verified_at' => now(),
        ]);

        $response = $this
            ->actingAs($user)
            ->get('http://tenant-b.localhost/app/admin/dashboard');

        $response->assertNotFound();
        $this->assertNotEquals($tenantB->id, $user->tenant_id);
    }
}
