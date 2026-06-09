<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'employee_id', 'leave_type_id', 'start_date', 'end_date', 'total_days', 'status', 'reason', 'attachment_path', 'approver_id', 'submitted_at', 'approved_at', 'rejected_at', 'cancelled_at', 'review_note'])]
class LeaveRequest extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'total_days' => 'decimal:1',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'approver_id');
    }

    public function scopeForTenant(Builder $query, int $tenantId): Builder
    {
        return $query->where('tenant_id', $tenantId);
    }

    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopePendingApproval(Builder $query): Builder
    {
        return $query->where('status', 'submitted');
    }

    public function scopeForEmployee(Builder $query, int $employeeId): Builder
    {
        return $query->where('employee_id', $employeeId);
    }

    public function calculateTotalDays(): float
    {
        $start = Carbon::parse($this->start_date);
        $end = Carbon::parse($this->end_date);

        return $start->diffInDaysFiltered(function (Carbon $date) {
            return ! $date->isWeekend();
        }, $end) + 1;
    }

    public function submit(): void
    {
        $this->status = 'submitted';
        $this->submitted_at = now();
        $this->total_days = $this->calculateTotalDays();
        $this->save();
    }

    public function approve(string $reviewNote = null): void
    {
        $this->status = 'approved';
        $this->approved_at = now();
        if ($reviewNote !== null) {
            $this->review_note = $reviewNote;
        }
        $this->save();
    }

    public function reject(string $reviewNote): void
    {
        $this->status = 'rejected';
        $this->rejected_at = now();
        $this->review_note = $reviewNote;
        $this->save();
    }

    public function cancel(): void
    {
        $this->status = 'cancelled';
        $this->cancelled_at = now();
        $this->save();
    }

    public function isPending(): bool
    {
        return in_array($this->status, ['draft', 'submitted'], true);
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['draft', 'submitted'], true);
    }
}
