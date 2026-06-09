<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Jobs\ProvisionTenantDefaultsJob;
use App\Jobs\SendTenantOnboardingEmailJob;
use App\Models\AuditLog;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class SignupController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('tenant/Signup');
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

        $user = null;

        DB::transaction(function () use ($validated, &$user) {
            $tenant = Tenant::query()->create([
                'name' => $validated['company_name'],
                'slug' => Str::slug($validated['company_name']).'-'.Str::lower($validated['subdomain']),
                'subdomain' => Str::lower($validated['subdomain']),
                'status' => 'pending_activation',
                'locale' => 'id',
                'timezone' => 'Asia/Jakarta',
            ]);

            $user = User::query()->create([
                'tenant_id' => $tenant->id,
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['password']),
                'role' => UserRole::TenantOwner,
            ]);

            AuditLog::query()->create([
                'actor_id' => $user->id,
                'tenant_id' => $tenant->id,
                'action' => 'tenant.self_signup',
                'target_type' => Tenant::class,
                'target_id' => (string) $tenant->id,
                'metadata' => [],
                'acted_at' => now(),
            ]);

            Auth::login($user);
        });

        ProvisionTenantDefaultsJob::dispatchSync($user->tenant_id, $user->id);
        SendTenantOnboardingEmailJob::dispatch($user->tenant_id, $user->id);

        event(new Registered($user));

        return to_route('tenant.admin.billing');
    }
}
