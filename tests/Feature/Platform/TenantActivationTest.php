<?php

namespace Tests\Feature\Platform;

use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantActivationTest extends TestCase
{
    use RefreshDatabase;

    public function test_platform_admin_can_activate_pending_tenant(): void
    {
        $admin = User::factory()->platformAdmin()->create([
            'email_verified_at' => now(),
        ]);

        $tenant = Tenant::query()->create([
            'name' => 'Tenant Demo',
            'slug' => 'tenant-demo',
            'subdomain' => 'tenant-demo',
            'status' => 'pending_activation',
        ]);

        $plan = Plan::query()->create([
            'code' => 'basic',
            'name' => 'Basic',
            'monthly_price' => 199000,
        ]);

        $subscription = Subscription::query()->create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'status' => 'pending_activation',
        ]);

        $invoice = Invoice::query()->create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id,
            'invoice_number' => 'INV-001',
            'amount' => 199000,
            'status' => 'pending_payment',
        ]);

        $response = $this
            ->actingAs($admin)
            ->post(route('platform.tenants.activate', $tenant));

        $response->assertRedirect();
        $this->assertEquals('active', $tenant->fresh()->status);
        $this->assertEquals('active', $subscription->fresh()->status);
        $this->assertEquals('paid', $invoice->fresh()->status);
    }
}
