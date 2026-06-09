<?php

namespace Tests\Feature\Tenant;

use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanSelectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_owner_can_select_plan_after_login(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Acme Tenant',
            'slug' => 'acme-tenant',
            'subdomain' => 'acme',
            'status' => 'pending_activation',
        ]);

        $plan = Plan::query()->create([
            'code' => 'basic',
            'name' => 'Basic',
            'description' => 'Basic plan',
            'monthly_price' => 199000,
            'employee_limit' => 25,
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::TenantOwner,
            'email_verified_at' => now(),
        ]);

        $response = $this
            ->actingAs($user)
            ->post('/app/admin/billing/plan', [
                'plan_id' => $plan->id,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseCount('subscriptions', 1);
        $this->assertDatabaseCount('invoices', 1);
        $this->assertEquals('pending_activation', Subscription::query()->first()->status);
        $this->assertEquals('pending_payment', Invoice::query()->first()->status);
        $this->assertEquals($plan->id, Subscription::query()->first()->plan_id);
    }

    public function test_dashboard_redirects_tenant_without_subscription_to_billing(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Acme Tenant',
            'slug' => 'acme-tenant',
            'subdomain' => 'acme',
            'status' => 'pending_activation',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::TenantOwner,
            'email_verified_at' => now(),
        ]);

        $this
            ->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect('/app/admin/billing');
    }
}
