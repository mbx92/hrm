<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\ShiftAssignment;
use App\Models\Tenant;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class AttendanceService
{
    public function resolveActiveShift(Employee $employee, CarbonInterface $date): ?Shift
    {
        $assignment = ShiftAssignment::query()
            ->where('employee_id', $employee->id)
            ->where('effective_start_date', '<=', $date->toDateString())
            ->where(function ($query) use ($date) {
                $query->whereNull('effective_end_date')
                    ->orWhere('effective_end_date', '>=', $date->toDateString());
            })
            ->where('is_primary', true)
            ->orderBy('effective_start_date', 'desc')
            ->first();

        if ($assignment) {
            return $assignment->shift()->where('is_active', true)->first();
        }

        return null;
    }

    public function getOrCreateRecord(Employee $employee, CarbonInterface $date): AttendanceRecord
    {
        return AttendanceRecord::query()->firstOrCreate(
            [
                'employee_id' => $employee->id,
                'attendance_date' => $date->format('Y-m-d'),
            ],
            [
                'tenant_id' => $employee->tenant_id,
                'status' => 'absent',
                'source' => 'web',
            ]
        );
    }

    public function calculateLateMinutes(Shift $shift, CarbonInterface $clockInTime): int
    {
        $shiftStart = Carbon::parse($shift->start_time)->setDateFrom($clockInTime);

        if ($clockInTime->lessThanOrEqualTo($shiftStart)) {
            return 0;
        }

        return (int) $shiftStart->diffInMinutes($clockInTime);
    }

    public function determineStatus(Shift $shift, CarbonInterface $clockInTime): string
    {
        $tenant = Tenant::query()->find($shift->tenant_id);
        $tolerance = 0;

        if ($tenant && $shift->workSchedule) {
            $tolerance = $shift->workSchedule->late_tolerance_minutes;
        }

        $lateMinutes = $this->calculateLateMinutes($shift, $clockInTime);

        if ($lateMinutes <= $tolerance) {
            return 'present';
        }

        return 'late';
    }

    public function clockIn(Employee $employee, ?CarbonInterface $at = null): AttendanceRecord
    {
        $now = $at ?? now();
        $date = $now->copy();

        $record = $this->getOrCreateRecord($employee, $date);

        if ($record->clock_in_at !== null) {
            throw new \RuntimeException('Sudah check-in hari ini.');
        }

        $shift = $this->resolveActiveShift($employee, $date);

        $record->clock_in_at = $now;
        $record->source = 'web';

        if ($shift) {
            $record->shift_id = $shift->id;
            $record->late_minutes = $this->calculateLateMinutes($shift, $now);
            $record->status = $this->determineStatus($shift, $now);
        } else {
            $record->status = 'present';
        }

        $record->save();

        return $record;
    }

    public function clockOut(Employee $employee, ?CarbonInterface $at = null): AttendanceRecord
    {
        $now = $at ?? now();
        $date = $now->copy();

        $record = AttendanceRecord::query()
            ->where('employee_id', $employee->id)
            ->whereDate('attendance_date', $date->format('Y-m-d'))
            ->first();

        if (! $record) {
            throw new \RuntimeException('Belum check-in hari ini.');
        }

        if ($record->clock_out_at !== null) {
            throw new \RuntimeException('Sudah check-out hari ini.');
        }

        $record->clock_out_at = $now;
        $record->save();

        return $record;
    }

    public function adjustRecord(AttendanceRecord $record, array $data, int $adjustedBy): void
    {
        if (isset($data['clock_in_at']) && $data['clock_in_at'] !== null) {
            $record->clock_in_at = $data['clock_in_at'];
        }

        if (isset($data['clock_out_at']) && $data['clock_out_at'] !== null) {
            $record->clock_out_at = $data['clock_out_at'];
        }

        if (isset($data['status']) && $data['status'] !== null) {
            $record->status = $data['status'];
        }

        if (isset($data['notes']) && $data['notes'] !== null) {
            $notes = $data['notes'];
            if ($record->notes) {
                $notes = $record->notes . "\n[Adjustment: " . $data['notes'] . "]";
            }
            $record->notes = $notes;
        }

        $record->source = 'manual_adjustment';
        $record->adjusted_by = $adjustedBy;
        $record->save();
    }
}
