<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Department;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class DepartmentController extends Controller
{
    public function index(): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        Gate::authorize('viewAny', Department::class);

        return Inertia::render('tenant/admin/Departments', [
            'departments' => Department::query()
                ->where('tenant_id', $tenant->id)
                ->latest()
                ->get()
                ->map(fn (Department $d) => [
                    'id' => $d->id,
                    'name' => $d->name,
                    'code' => $d->code,
                    'description' => $d->description,
                    'is_active' => $d->is_active,
                ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        Gate::authorize('create', Department::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ]);

        $department = Department::query()->create([
            'tenant_id' => $tenant->id,
            ...$validated,
        ]);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'department.created',
            'target_type' => Department::class,
            'target_id' => (string) $department->id,
            'metadata' => ['name' => $department->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Departemen berhasil dibuat.');
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $department->tenant_id === $tenant->id, 404);

        Gate::authorize('update', $department);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ]);

        $department->update($validated);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'department.updated',
            'target_type' => Department::class,
            'target_id' => (string) $department->id,
            'metadata' => ['name' => $department->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Departemen berhasil diperbarui.');
    }

    public function toggleActive(Department $department): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $department->tenant_id === $tenant->id, 404);

        Gate::authorize('update', $department);

        $department->update(['is_active' => ! $department->is_active]);

        return back()->with('success', $department->is_active ? 'Departemen diaktifkan.' : 'Departemen dinonaktifkan.');
    }

    public function destroy(Request $request, Department $department): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $department->tenant_id === $tenant->id, 404);

        Gate::authorize('delete', $department);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'department.deleted',
            'target_type' => Department::class,
            'target_id' => (string) $department->id,
            'metadata' => ['name' => $department->name],
            'acted_at' => now(),
        ]);

        $department->delete();

        return back()->with('success', 'Departemen berhasil dihapus.');
    }
}
