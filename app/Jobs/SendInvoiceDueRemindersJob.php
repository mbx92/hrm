<?php

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\Invoice;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendInvoiceDueRemindersJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        Invoice::query()
            ->whereIn('status', ['pending_payment', 'payment_submitted'])
            ->whereDate('due_date', '<=', now()->addDays(3)->toDateString())
            ->each(function (Invoice $invoice): void {
                AuditLog::query()->create([
                    'tenant_id' => $invoice->tenant_id,
                    'action' => 'invoice.due_reminder_scheduled',
                    'target_type' => Invoice::class,
                    'target_id' => (string) $invoice->id,
                    'metadata' => ['due_date' => $invoice->due_date?->toDateString()],
                    'acted_at' => now(),
                ]);
            });
    }
}
