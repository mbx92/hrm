<?php

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\Employee;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendContractReminderJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        Employee::query()
            ->whereNotNull('contract_end_date')
            ->whereDate('contract_end_date', '<=', now()->addDays(30)->toDateString())
            ->each(function (Employee $employee): void {
                AuditLog::query()->create([
                    'tenant_id' => $employee->tenant_id,
                    'action' => 'employee.contract_reminder_scheduled',
                    'target_type' => Employee::class,
                    'target_id' => (string) $employee->id,
                    'metadata' => ['contract_end_date' => $employee->contract_end_date?->toDateString()],
                    'acted_at' => now(),
                ]);
            });
    }
}
