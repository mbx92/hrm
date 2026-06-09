<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Subscription;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class BillingController extends Controller
{
    public function show(): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        $subscription = $tenant?->subscriptions()->with('plan')->latest()->first();

        return Inertia::render('tenant/admin/Billing', [
            'currentPlan' => $subscription?->plan ? [
                'name' => $subscription->plan->name,
                'billing_cycle' => $subscription->billing_cycle,
                'status' => $subscription->status,
            ] : null,
            'plans' => Plan::query()
                ->where('is_active', true)
                ->orderBy('monthly_price')
                ->get(['id', 'code', 'name', 'description', 'monthly_price', 'employee_limit'])
                ->map(fn (Plan $plan) => [
                    'id' => $plan->id,
                    'code' => $plan->code,
                    'name' => $plan->name,
                    'description' => $plan->description,
                    'monthly_price' => $plan->monthly_price,
                    'employee_limit' => $plan->employee_limit,
                ]),
            'invoices' => Invoice::query()
                ->where('tenant_id', $tenant?->id)
                ->latest()
                ->get()
                ->map(fn (Invoice $invoice) => [
                    'id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                    'amount' => $invoice->amount,
                    'status' => $invoice->status,
                    'due_date' => $invoice->due_date?->format('d M Y'),
                    'payment_reference' => $invoice->payment_reference,
                    'proof_uploaded' => filled($invoice->proof_path),
                    'proof_name' => $invoice->proof_path ? basename($invoice->proof_path) : null,
                ]),
        ]);
    }

    public function selectPlan(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();

        abort_unless($tenant, 404);

        if ($tenant->subscriptions()->exists()) {
            return back()->with('success', 'Paket tenant sudah dipilih.');
        }

        $validated = $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
        ]);

        $plan = Plan::query()->findOrFail($validated['plan_id']);

        $subscription = Subscription::query()->create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'status' => 'pending_activation',
            'billing_cycle' => 'monthly',
        ]);

        $invoice = Invoice::query()->create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id,
            'invoice_number' => 'INV-'.now()->format('Ymd').'-'.$tenant->id,
            'amount' => $plan->monthly_price,
            'status' => 'pending_payment',
            'due_date' => now()->addDays(7),
        ]);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'tenant.plan_selected',
            'target_type' => Plan::class,
            'target_id' => (string) $plan->id,
            'metadata' => [
                'subscription_id' => $subscription->id,
                'invoice_id' => $invoice->id,
                'plan_code' => $plan->code,
            ],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Paket berhasil dipilih. Silakan lanjutkan pembayaran invoice.');
    }

    public function submitPayment(Request $request, Invoice $invoice): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();

        abort_unless($tenant && $invoice->tenant_id === $tenant->id, 404);

        $validated = $request->validate([
            'payment_reference' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $proofPath = $invoice->proof_path;

        if ($request->hasFile('payment_proof')) {
            if ($proofPath) {
                Storage::disk('local')->delete($proofPath);
            }

            $proofPath = $request->file('payment_proof')->store("billing-proofs/tenant-{$tenant->id}", 'local');
        }

        $invoice->update([
            'payment_reference' => $validated['payment_reference'],
            'notes' => $validated['notes'] ?? null,
            'proof_path' => $proofPath,
            'status' => $proofPath ? 'payment_submitted' : $invoice->status,
        ]);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => $proofPath ? 'invoice.payment_submission_updated' : 'invoice.payment_reference_submitted',
            'target_type' => Invoice::class,
            'target_id' => (string) $invoice->id,
            'metadata' => [
                'invoice_number' => $invoice->invoice_number,
                'proof_path' => $proofPath,
            ],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Referensi dan bukti pembayaran berhasil dikirim.');
    }
}
