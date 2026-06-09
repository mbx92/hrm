<?php

namespace Tests\Feature\Tenant;

use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BillingProofUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_admin_can_upload_payment_proof(): void
    {
        Storage::fake('local');

        $tenant = Tenant::query()->create([
            'name' => 'Tenant Billing',
            'slug' => 'tenant-billing',
            'subdomain' => 'tenant-billing',
            'status' => 'active',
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
            'invoice_number' => 'INV-BILL-001',
            'amount' => 199000,
            'status' => 'pending_payment',
        ]);

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => UserRole::TenantOwner,
            'email_verified_at' => now(),
        ]);

        $response = $this
            ->actingAs($user)
            ->post("/app/admin/billing/{$invoice->id}/payment-reference", [
                'payment_reference' => 'TRX-001',
                'notes' => 'Transfer via bank',
                'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
            ]);

        $response->assertRedirect();
        $invoice->refresh();

        $this->assertEquals('payment_submitted', $invoice->status);
        $this->assertNotNull($invoice->proof_path);
        Storage::disk('local')->assertExists($invoice->proof_path);
    }
}
