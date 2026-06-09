<?php

namespace App\Http\Controllers\Platform;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Jobs\ProvisionTenantDefaultsJob;
use App\Jobs\SendTenantActivationEmailJob;
use App\Jobs\SendTenantOnboardingEmailJob;
use App\Models\AuditLog;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class TenantController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('platform/Tenants/Index', [
            'tenants' => Tenant::query()
                ->with(['subscriptions.plan', 'invoices', 'users'])
                ->latest()
                ->get()
                ->map(fn (Tenant $tenant) => [
                    'id' => $tenant->id,
                    'name' => $tenant->name,
                    'subdomain' => $tenant->subdomain,
                    'status' => $tenant->status,
                    'locale' => $tenant->locale,
                    'timezone' => $tenant->timezone,
                    'plan' => $tenant->subscriptions->last()?->plan?->name,
                    'invoice_status' => $tenant->invoices->last()?->status,
                    'created_at' => $tenant->created_at?->format('d M Y'),
                    'admin_name' => $tenant->users->firstWhere('role', UserRole::TenantOwner)?->name,
                    'admin_email' => $tenant->users->firstWhere('role', UserRole::TenantOwner)?->email,
                ]),
            'timezones' => $this->timezones(),
        ]);
    }

    public function activate(Request $request, Tenant $tenant): RedirectResponse
    {
        $subscription = $tenant->subscriptions()->latest()->first();
        $invoice = $tenant->invoices()->latest()->first();

        $tenant->update(['status' => 'active']);

        if ($subscription) {
            $subscription->update([
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addMonth(),
            ]);
        }

        if ($invoice) {
            $invoice->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        }

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'tenant.activated',
            'target_type' => Tenant::class,
            'target_id' => (string) $tenant->id,
            'metadata' => [
                'subscription_id' => $subscription?->id,
                'invoice_id' => $invoice?->id,
            ],
            'acted_at' => now(),
        ]);

        SendTenantActivationEmailJob::dispatch($tenant->id);

        return back()->with('success', 'Tenant berhasil diaktifkan.');
    }

    public function update(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'subdomain' => [
                'required',
                'alpha_dash',
                'max:50',
                Rule::unique('tenants', 'subdomain')->ignore($tenant->id),
                Rule::notIn(config('tenancy.reserved_subdomains', [])),
            ],
            'locale' => ['required', 'string', 'max:10'],
            'timezone' => ['required', 'string', 'max:50'],
            'is_active' => ['required', 'boolean'],
        ]);

        $wasPending = $tenant->status === 'pending_activation';
        $shouldActivate = $validated['is_active'] && $wasPending;

        $tenant->update([
            'name' => $validated['company_name'],
            'subdomain' => Str::lower($validated['subdomain']),
            'slug' => Str::slug($validated['company_name']).'-'.Str::lower($validated['subdomain']),
            'locale' => $validated['locale'],
            'timezone' => $validated['timezone'],
            'status' => $validated['is_active'] ? 'active' : 'pending_activation',
        ]);

        if ($shouldActivate) {
            $subscription = $tenant->subscriptions()->latest()->first();
            $invoice = $tenant->invoices()->latest()->first();

            if ($subscription) {
                $subscription->update([
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => now()->addMonth(),
                ]);
            }

            if ($invoice) {
                $invoice->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            }

            SendTenantActivationEmailJob::dispatch($tenant->id);
        }

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'tenant.updated_by_platform',
            'target_type' => Tenant::class,
            'target_id' => (string) $tenant->id,
            'metadata' => [
                'is_active' => $validated['is_active'],
            ],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Perusahaan berhasil diperbarui.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'subdomain' => [
                'required',
                'alpha_dash',
                'max:50',
                'unique:tenants,subdomain',
                Rule::notIn(config('tenancy.reserved_subdomains', [])),
            ],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $tenant = null;
        $admin = null;

        DB::transaction(function () use ($request, $validated, &$tenant, &$admin) {
            $tenant = Tenant::query()->create([
                'name' => $validated['company_name'],
                'slug' => Str::slug($validated['company_name']).'-'.Str::lower($validated['subdomain']),
                'subdomain' => Str::lower($validated['subdomain']),
                'status' => 'pending_activation',
                'locale' => 'id',
                'timezone' => 'Asia/Jakarta',
            ]);

            $admin = User::query()->create([
                'tenant_id' => $tenant->id,
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['password']),
                'role' => UserRole::TenantOwner,
            ]);

            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'tenant_id' => $tenant->id,
                'action' => 'tenant.created_by_platform',
                'target_type' => Tenant::class,
                'target_id' => (string) $tenant->id,
                'metadata' => [
                    'admin_user_id' => $admin->id,
                ],
                'acted_at' => now(),
            ]);
        });

        ProvisionTenantDefaultsJob::dispatchSync($tenant->id, $admin->id);
        SendTenantOnboardingEmailJob::dispatch($tenant->id, $admin->id);

        return back()->with('success', 'Perusahaan berhasil dibuat.');
    }

    private function timezones(): array
    {
        return [
            ['value' => 'Asia/Jakarta', 'label' => 'WIB — Asia/Jakarta (UTC+7)'],
            ['value' => 'Asia/Makassar', 'label' => 'WITA — Asia/Makassar (UTC+8)'],
            ['value' => 'Asia/Jayapura', 'label' => 'WIT — Asia/Jayapura (UTC+9)'],
            ['value' => 'Asia/Singapore', 'label' => 'Asia/Singapore (UTC+8)'],
        ];
    }
}
