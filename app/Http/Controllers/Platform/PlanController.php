<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PlanController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('platform/Plans/Index', [
            'plans' => Plan::query()
                ->withCount('subscriptions')
                ->latest()
                ->get()
                ->map(fn (Plan $plan) => [
                    'id' => $plan->id,
                    'code' => $plan->code,
                    'name' => $plan->name,
                    'description' => $plan->description,
                    'monthly_price' => (int) $plan->monthly_price,
                    'annual_price' => $plan->annual_price ? (int) $plan->annual_price : null,
                    'employee_limit' => $plan->employee_limit,
                    'feature_flags' => $plan->feature_flags ?? [],
                    'is_active' => $plan->is_active,
                    'subscriptions_count' => $plan->subscriptions_count,
                ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:plans,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'annual_price' => ['nullable', 'numeric', 'min:0'],
            'employee_limit' => ['nullable', 'integer', 'min:1'],
            'feature_flags' => ['nullable', 'array'],
            'feature_flags.*' => ['string'],
            'is_active' => ['boolean'],
        ]);

        $plan = Plan::query()->create($validated);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'action' => 'plan.created',
            'target_type' => Plan::class,
            'target_id' => (string) $plan->id,
            'metadata' => ['code' => $plan->code, 'name' => $plan->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Paket berhasil dibuat.');
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('plans', 'code')->ignore($plan->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'annual_price' => ['nullable', 'numeric', 'min:0'],
            'employee_limit' => ['nullable', 'integer', 'min:1'],
            'feature_flags' => ['nullable', 'array'],
            'feature_flags.*' => ['string'],
            'is_active' => ['boolean'],
        ]);

        $plan->update($validated);

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'action' => 'plan.updated',
            'target_type' => Plan::class,
            'target_id' => (string) $plan->id,
            'metadata' => ['code' => $plan->code, 'name' => $plan->name],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Request $request, Plan $plan): RedirectResponse
    {
        if ($plan->subscriptions()->exists()) {
            return back()->with('error', 'Paket tidak dapat dihapus karena masih digunakan oleh langganan aktif.');
        }

        $planCode = $plan->code;
        $planName = $plan->name;
        $plan->delete();

        AuditLog::query()->create([
            'actor_id' => $request->user()->id,
            'action' => 'plan.deleted',
            'target_type' => Plan::class,
            'target_id' => (string) $plan->id,
            'metadata' => ['code' => $planCode, 'name' => $planName],
            'acted_at' => now(),
        ]);

        return back()->with('success', 'Paket berhasil dihapus.');
    }
}
