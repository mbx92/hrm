<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class BranchController extends Controller
{
    public function index(): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        Gate::authorize('viewAny', Branch::class);

        return Inertia::render('tenant/admin/Branches', [
            'branches' => Branch::query()
                ->where('tenant_id', $tenant->id)
                ->latest()
                ->get()
                ->map(fn (Branch $b) => [
                    'id' => $b->id,
                    'name' => $b->name,
                    'code' => $b->code,
                    'address' => $b->address,
                ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        Gate::authorize('create', Branch::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $branch = Branch::query()->create([
            'tenant_id' => $tenant->id,
            ...$validated,
        ]);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'branch.created',
            'target_type' => Branch::class,
            'target_id' => (string) $branch->id,
            'metadata' => ['name' => $branch->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Cabang berhasil dibuat.');
    }

    public function update(Request $request, Branch $branch): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $branch->tenant_id === $tenant->id, 404);

        Gate::authorize('update', $branch);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $branch->update($validated);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'branch.updated',
            'target_type' => Branch::class,
            'target_id' => (string) $branch->id,
            'metadata' => ['name' => $branch->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Cabang berhasil diperbarui.');
    }

    public function destroy(Request $request, Branch $branch): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $branch->tenant_id === $tenant->id, 404);

        Gate::authorize('delete', $branch);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'branch.deleted',
            'target_type' => Branch::class,
            'target_id' => (string) $branch->id,
            'metadata' => ['name' => $branch->name],
            'acted_at' => now(),
        ]);

        $branch->delete();

        return back()->with('success', 'Cabang berhasil dihapus.');
    }
}
