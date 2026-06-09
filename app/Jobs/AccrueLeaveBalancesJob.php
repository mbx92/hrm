<?php

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\Tenant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AccrueLeaveBalancesJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        Tenant::query()->each(function (Tenant $tenant): void {
            AuditLog::query()->create([
                'tenant_id' => $tenant->id,
                'action' => 'leave.accrual_stub_ran',
                'target_type' => Tenant::class,
                'target_id' => (string) $tenant->id,
                'metadata' => ['month' => now()->format('Y-m')],
                'acted_at' => now(),
            ]);
        });
    }
}
