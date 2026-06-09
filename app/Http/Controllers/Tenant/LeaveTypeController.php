<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\LeaveType;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LeaveTypeController extends Controller
{
    public function index(Request $request): Response
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        return Inertia::render('tenant/admin/LeaveTypes/Index', [
            'leaveTypes' => LeaveType::query()
                ->forTenant($tenant->id)
                ->latest()
                ->get()
                ->map(fn (LeaveType $lt) => [
                    'id' => $lt->id,
                    'name' => $lt->name,
                    'code' => $lt->code,
                    'description' => $lt->description,
                    'default_quota' => $lt->default_quota,
                    'is_paid' => $lt->is_paid,
                    'allow_carry_forward' => $lt->allow_carry_forward,
                    'max_carry_forward' => $lt->max_carry_forward,
                    'min_days_per_request' => $lt->min_days_per_request,
                    'max_days_per_request' => $lt->max_days_per_request,
                    'requires_attachment' => $lt->requires_attachment,
                    'applicable_gender' => $lt->applicable_gender,
                    'is_active' => $lt->is_active,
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
            'code' => ['nullable', 'string', 'max:30', 'unique:leave_types,code,NULL,id,tenant_id,' . $tenant->id],
            'description' => ['nullable', 'string'],
            'default_quota' => ['required', 'integer', 'min:1'],
            'is_paid' => ['boolean'],
            'allow_carry_forward' => ['boolean'],
            'max_carry_forward' => ['nullable', 'integer', 'min:0'],
            'min_days_per_request' => ['nullable', 'integer', 'min:1'],
            'max_days_per_request' => ['nullable', 'integer', 'min:1'],
            'requires_attachment' => ['boolean'],
            'applicable_gender' => ['required', 'string', 'in:all,male,female'],
            'is_active' => ['boolean'],
        ]);

        $leaveType = LeaveType::query()->create([
            'tenant_id' => $tenant->id,
            ...$validated,
        ]);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'leave_type.created',
            'target_type' => LeaveType::class,
            'target_id' => (string) $leaveType->id,
            'metadata' => ['name' => $leaveType->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Tipe cuti berhasil dibuat.');
    }

    public function update(Request $request, LeaveType $leaveType): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $leaveType->tenant_id === $tenant->id, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:30', 'unique:leave_types,code,' . $leaveType->id . ',id,tenant_id,' . $tenant->id],
            'description' => ['nullable', 'string'],
            'default_quota' => ['required', 'integer', 'min:1'],
            'is_paid' => ['boolean'],
            'allow_carry_forward' => ['boolean'],
            'max_carry_forward' => ['nullable', 'integer', 'min:0'],
            'min_days_per_request' => ['nullable', 'integer', 'min:1'],
            'max_days_per_request' => ['nullable', 'integer', 'min:1'],
            'requires_attachment' => ['boolean'],
            'applicable_gender' => ['required', 'string', 'in:all,male,female'],
            'is_active' => ['boolean'],
        ]);

        $leaveType->update($validated);
        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'leave_type.updated',
            'target_type' => LeaveType::class,
            'target_id' => (string) $leaveType->id,
            'metadata' => ['name' => $leaveType->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Tipe cuti berhasil diperbarui.');
    }

    public function destroy(Request $request, LeaveType $leaveType): RedirectResponse
    {
        $tenant = app(CurrentTenant::class)->get();
        abort_unless($tenant && $leaveType->tenant_id === $tenant->id, 404);
        abort_unless(in_array($request->user()->role, [
            UserRole::TenantOwner,
            UserRole::HrAdmin,
        ], true), 403);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'tenant_id' => $tenant->id,
            'action' => 'leave_type.deleted',
            'target_type' => LeaveType::class,
            'target_id' => (string) $leaveType->id,
            'metadata' => ['name' => $leaveType->name],
            'acted_at' => now(),
        ]);

        $leaveType->delete();

        return back()->with('success', 'Tipe cuti berhasil dihapus.');
    }
}
