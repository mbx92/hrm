<?php

namespace App\Console\Commands;

use App\Models\AttendanceRecord;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AutoMarkAbsentAttendance extends Command
{
    protected $signature = 'attendance:auto-mark-absent';
    protected $description = 'Mark employees as absent if they have not checked in by end of workday';

    public function handle(): int
    {
        $yesterday = Carbon::yesterday();

        $records = AttendanceRecord::query()
            ->where('attendance_date', $yesterday->toDateString())
            ->whereNull('clock_in_at')
            ->where('status', 'absent')
            ->count();

        $this->info("Found {$records} absent records for {$yesterday->toDateString()}. Auto-marking is idempotent (records default to absent).");

        return self::SUCCESS;
    }
}
