<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CompanyProfile;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class CompanyProfileController extends Controller
{
    public function show(): Response
    {
        $tenant = app(CurrentTenant::class)->get();

        abort_unless($tenant, 404);

        Gate::authorize('view', [CompanyProfile::class]);

        return Inertia::render('tenant/admin/CompanyProfile', [
            'companyName' => $tenant->name,
            'locale' => $tenant->locale,
            'timezone' => $tenant->timezone,
            'profile' => $tenant->companyProfile ? [
                'address' => $tenant->companyProfile->address,
                'phone' => $tenant->companyProfile->phone,
                'email' => $tenant->companyProfile->email,
                'website' => $tenant->companyProfile->website,
                'tax_id' => $tenant->companyProfile->tax_id,
                'industry' => $tenant->companyProfile->industry,
                'company_size' => $tenant->companyProfile->company_size,
            ] : null,
            'timezones' => $this->timezones(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();

        abort_unless($tenant, 404);

        Gate::authorize('update', [CompanyProfile::class]);

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'tax_id' => ['nullable', 'string', 'max:50'],
            'industry' => ['nullable', 'string', 'max:100'],
            'company_size' => ['nullable', 'string', 'max:50'],
            'locale' => ['required', 'string', 'max:10'],
            'timezone' => ['required', 'string', 'max:50'],
        ]);

        $tenant->update([
            'name' => $validated['company_name'],
            'locale' => $validated['locale'],
            'timezone' => $validated['timezone'],
        ]);

        $profileData = [
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'website' => $validated['website'] ?? null,
            'tax_id' => $validated['tax_id'] ?? null,
            'industry' => $validated['industry'] ?? null,
            'company_size' => $validated['company_size'] ?? null,
        ];

        if ($tenant->companyProfile) {
            $tenant->companyProfile->update($profileData);
        } else {
            CompanyProfile::query()->create([
                'tenant_id' => $tenant->id,
                ...$profileData,
            ]);
        }

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'company_profile.updated',
            'target_type' => CompanyProfile::class,
            'target_id' => (string) ($tenant->companyProfile?->id ?? ''),
            'metadata' => [
                'tenant_id' => $tenant->id,
                'company_name' => $validated['company_name'],
                'locale' => $validated['locale'],
                'timezone' => $validated['timezone'],
            ],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Profil perusahaan berhasil diperbarui.');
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
