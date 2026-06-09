<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Shift;
use App\Models\WorkSchedule;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WorkScheduleController extends Controller
{
    public function index(Request $request): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        return Inertia::render('tenant/admin/WorkSchedules/Index', [
            'schedules' => WorkSchedule::query()
                ->where('tenant_id', $tenant->id)
                ->latest()
                ->get()
                ->map(fn (WorkSchedule $ws) => [
                    'id' => $ws->id,
                    'name' => $ws->name,
                    'is_default' => $ws->is_default,
                    'schedule_label' => $this->scheduleLabel($ws),
                    'timezone' => $ws->timezone ?? $tenant->timezone,
                    'late_tolerance_minutes' => $ws->late_tolerance_minutes,
                    'show_redirect_footer' => true,
                ]),
            'shifts' => Shift::query()
                ->where('tenant_id', $tenant->id)
                ->latest()
                ->get()
                ->map(fn (Shift $s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                    'code' => $s->code,
                    'start_time' => $s->start_time,
                    'end_time' => $s->end_time,
                    'check_in_start_time' => $s->check_in_start_time,
                    'check_in_end_time' => $s->check_in_end_time,
                    'break_minutes' => $s->break_minutes,
                    'is_active' => $s->is_active,
                ]),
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
            'timezone' => ['nullable', 'string', 'max:50'],
            'workdays' => ['nullable', 'array'],
            'default_start_time' => ['nullable', 'date_format:H:i'],
            'default_end_time' => ['nullable', 'date_format:H:i'],
            'late_tolerance_minutes' => ['nullable', 'integer', 'min:0'],
            'is_default' => ['boolean'],
        ]);

        if (! empty($validated['is_default'])) {
            WorkSchedule::query()
                ->where('tenant_id', $tenant->id)
                ->update(['is_default' => false]);
        }

        $validated['workdays'] = $validated['workdays'] ?? ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

        $schedule = WorkSchedule::query()->create([
            'tenant_id' => $tenant->id,
            ...$validated,
        ]);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'work_schedule.created',
            'target_type' => WorkSchedule::class,
            'target_id' => (string) $schedule->id,
            'metadata' => ['name' => $schedule->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Jadwal kerja berhasil dibuat.');
    }

    public function update(Request $request, WorkSchedule $workSchedule): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $workSchedule->tenant_id === $tenant->id, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'timezone' => ['nullable', 'string', 'max:50'],
            'workdays' => ['nullable', 'array'],
            'default_start_time' => ['nullable', 'date_format:H:i'],
            'default_end_time' => ['nullable', 'date_format:H:i'],
            'late_tolerance_minutes' => ['nullable', 'integer', 'min:0'],
            'is_default' => ['boolean'],
        ]);

        if (! empty($validated['is_default'])) {
            WorkSchedule::query()
                ->where('tenant_id', $tenant->id)
                ->where('id', '!=', $workSchedule->id)
                ->update(['is_default' => false]);
        }

        $workSchedule->update($validated);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'work_schedule.updated',
            'target_type' => WorkSchedule::class,
            'target_id' => (string) $workSchedule->id,
            'metadata' => ['name' => $workSchedule->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Jadwal kerja berhasil diperbarui.');
    }

    public function destroy(Request $request, WorkSchedule $workSchedule): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $workSchedule->tenant_id === $tenant->id, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'work_schedule.deleted',
            'target_type' => WorkSchedule::class,
            'target_id' => (string) $workSchedule->id,
            'metadata' => ['name' => $workSchedule->name],
            'acted_at' => now(),
        ]);

        $workSchedule->delete();

        return back()->with('success', 'Jadwal kerja berhasil dihapus.');
    }

    public function storeShift(Request $request): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'check_in_start_time' => ['nullable', 'date_format:H:i'],
            'check_in_end_time' => ['nullable', 'date_format:H:i'],
            'break_minutes' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'work_schedule_id' => ['nullable', 'exists:work_schedules,id'],
        ]);

        $shift = Shift::query()->create([
            'tenant_id' => $tenant->id,
            ...$validated,
        ]);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'shift.created',
            'target_type' => Shift::class,
            'target_id' => (string) $shift->id,
            'metadata' => ['name' => $shift->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Shift berhasil dibuat.');
    }

    public function updateShift(Request $request, Shift $shift): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $shift->tenant_id === $tenant->id, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'check_in_start_time' => ['nullable', 'date_format:H:i'],
            'check_in_end_time' => ['nullable', 'date_format:H:i'],
            'break_minutes' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'work_schedule_id' => ['nullable', 'exists:work_schedules,id'],
        ]);

        $shift->update($validated);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'shift.updated',
            'target_type' => Shift::class,
            'target_id' => (string) $shift->id,
            'metadata' => ['name' => $shift->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Shift berhasil diperbarui.');
    }

    public function destroyShift(Request $request, Shift $shift): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $shift->tenant_id === $tenant->id, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'shift.deleted',
            'target_type' => Shift::class,
            'target_id' => (string) $shift->id,
            'metadata' => ['name' => $shift->name],
            'acted_at' => now(),
        ]);

        $shift->delete();

        return back()->with('success', 'Shift berhasil dihapus.');
    }

    public function toggleShiftActive(Request $request, Shift $shift): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $shift->tenant_id === $tenant->id, 404);

        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $shift->update(['is_active' => ! $shift->is_active]);

        return back()->with('success', $shift->is_active ? 'Shift diaktifkan.' : 'Shift dinonaktifkan.');
    }

    private function scheduleLabel(WorkSchedule $schedule): string
    {
        $days = $schedule->workdays ?? ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $start = $schedule->default_start_time ? substr($schedule->default_start_time, 0, 5) : '09:00';
        $end = $schedule->default_end_time ? substr($schedule->default_end_time, 0, 5) : '17:00';

        $dayLabels = [
            'Senin' => 'Sen',
            'Selasa' => 'Sel',
            'Rabu' => 'Rab',
            'Kamis' => 'Kam',
            'Jumat' => 'Jum',
            'Sabtu' => 'Sab',
            'Minggu' => 'Min',
        ];

        $shortDays = array_map(fn ($d) => $dayLabels[$d] ?? $d, $days);
        $dayRange = count($shortDays) > 1
            ? $shortDays[0] . ' - ' . $shortDays[count($shortDays) - 1]
            : $shortDays[0];

        return $dayRange . ', ' . $start . ' - ' . $end;
    }
}
