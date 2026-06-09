<?php

namespace App\Jobs;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class LeaveNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected LeaveRequest $leaveRequest,
        protected string $event,
    ) {}

    public function handle(): void
    {
        $employeeName = $this->leaveRequest->employee->full_name;
        $leaveType = $this->leaveRequest->leaveType->name;
        $dateRange = $this->leaveRequest->start_date->format('d/m/Y')
            . ' - '
            . $this->leaveRequest->end_date->format('d/m/Y');

        $message = match ($this->event) {
            'submitted' => "Permintaan cuti baru: {$employeeName} ({$leaveType}, {$dateRange})",
            'approved' => "Cuti disetujui: {$employeeName} ({$leaveType}, {$dateRange})",
            'rejected' => "Cuti ditolak: {$employeeName} ({$leaveType}, {$dateRange})",
            'cancelled' => "Cuti dibatalkan: {$employeeName} ({$leaveType}, {$dateRange})",
            default => "Notifikasi cuti: {$employeeName} ({$leaveType}, {$dateRange})",
        };

        Log::info("[LeaveNotification] {$message}", [
            'leave_request_id' => $this->leaveRequest->id,
            'event' => $this->event,
            'tenant_id' => $this->leaveRequest->tenant_id,
        ]);
    }
}
