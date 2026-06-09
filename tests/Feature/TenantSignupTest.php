<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantSignupTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_tenant_signup_creates_pending_tenant_and_owner(): void
    {
        $response = $this->post('/signup', [
            'company_name' => 'Acme Nusantara',
            'subdomain' => 'acme',
            'admin_name' => 'Acme Owner',
            'admin_email' => 'owner@acme.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $tenant = Tenant::query()->first();
        $user = User::query()->first();

        $response->assertRedirect('/app/admin/billing');
        $this->assertAuthenticatedAs($user);
        $this->assertEquals('pending_activation', $tenant->status);
        $this->assertEquals($tenant->id, $user->tenant_id);
        $this->assertDatabaseCount('subscriptions', 0);
        $this->assertDatabaseCount('invoices', 0);
        $this->assertDatabaseCount('employees', 1);
        $this->assertEquals($user->id, Employee::query()->first()->user_id);
    }
}
