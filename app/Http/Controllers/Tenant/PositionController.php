<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Position;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PositionController extends Controller
{
    public function index(): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        Gate::authorize('viewAny', Position::class);

        return Inertia::render('tenant/admin/Positions', [
            'positions' => Position::query()
                ->where('tenant_id', $tenant->id)
                ->latest()
                ->get()
                ->map(fn (Position $p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'code' => $p->code,
                    'is_active' => $p->is_active,
                ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        Gate::authorize('create', Position::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
            'is_active' => ['boolean'],
        ]);

        $position = Position::query()->create([
            'tenant_id' => $tenant->id,
            ...$validated,
        ]);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'position.created',
            'target_type' => Position::class,
            'target_id' => (string) $position->id,
            'metadata' => ['name' => $position->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Jabatan berhasil dibuat.');
    }

    public function update(Request $request, Position $position): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $position->tenant_id === $tenant->id, 404);

        Gate::authorize('update', $position);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
            'is_active' => ['boolean'],
        ]);

        $position->update($validated);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'position.updated',
            'target_type' => Position::class,
            'target_id' => (string) $position->id,
            'metadata' => ['name' => $position->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function toggleActive(Position $position): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $position->tenant_id === $tenant->id, 404);

        Gate::authorize('update', $position);

        $position->update(['is_active' => ! $position->is_active]);

        return back()->with('success', $position->is_active ? 'Jabatan diaktifkan.' : 'Jabatan dinonaktifkan.');
    }

    public function destroy(Request $request, Position $position): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $position->tenant_id === $tenant->id, 404);

        Gate::authorize('delete', $position);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'position.deleted',
            'target_type' => Position::class,
            'target_id' => (string) $position->id,
            'metadata' => ['name' => $position->name],
            'acted_at' => now(),
        ]);

        $position->delete();

        return back()->with('success', 'Jabatan berhasil dihapus.');
    }
}
