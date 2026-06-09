<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Holiday;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HolidayController extends Controller
{
    public function index(Request $request): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $year = $request->integer('year', (int) now()->year);

        return Inertia::render('tenant/admin/Holidays/Index', [
            'holidays' => Holiday::query()
                ->forTenant($tenant->id)
                ->forYear($year)
                ->orderBy('holiday_date')
                ->get()
                ->map(fn (Holiday $h) => [
                    'id' => $h->id,
                    'name' => $h->name,
                    'holiday_date' => $h->holiday_date->format('Y-m-d'),
                    'description' => $h->description,
                    'is_recurring_yearly' => $h->is_recurring_yearly,
                    'is_active' => $h->is_active,
                ]),
            'currentYear' => $year,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'holiday_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'is_recurring_yearly' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $holiday = Holiday::query()->create([
            'tenant_id' => $tenant->id,
            ...$validated,
        ]);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'holiday.created',
            'target_type' => Holiday::class,
            'target_id' => (string) $holiday->id,
            'metadata' => ['name' => $holiday->name, 'date' => $holiday->holiday_date->format('Y-m-d')],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function update(Request $request, Holiday $holiday): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $holiday->tenant_id === $tenant->id, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'holiday_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'is_recurring_yearly' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $holiday->update($validated);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'holiday.updated',
            'target_type' => Holiday::class,
            'target_id' => (string) $holiday->id,
            'metadata' => ['name' => $holiday->name, 'date' => $holiday->holiday_date->format('Y-m-d')],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Hari libur berhasil diperbarui.');
    }

    public function destroy(Request $request, Holiday $holiday): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $holiday->tenant_id === $tenant->id, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'holiday.deleted',
            'target_type' => Holiday::class,
            'target_id' => (string) $holiday->id,
            'metadata' => ['name' => $holiday->name, 'date' => $holiday->holiday_date->format('Y-m-d')],
            'acted_at' => now(),
        ]);

        $holiday->delete();

        return back()->with('success', 'Hari libur berhasil dihapus.');
    }
}
