<?php

namespace App\Jobs;

use App\Models\Employee;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProvisionTenantDefaultsJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $tenantId,
        public ?int $ownerUserId = null,
    ) {}

    public function handle(): void
    {
        $tenant = Tenant::query()->find($this->tenantId);

        if (! $tenant) {
            return;
        }

        $tenant->update([
            'settings' => array_merge([
                'attendance_source' => ['web', 'manual_adjustment'],
                'timezone' => $tenant->timezone,
                'locale' => $tenant->locale,
            ], $tenant->settings ?? []),
        ]);

        if ($this->ownerUserId) {
            $owner = User::query()->find($this->ownerUserId);

            if ($owner && ! Employee::query()->where('user_id', $owner->id)->exists()) {
                Employee::query()->create([
                    'tenant_id' => $tenant->id,
                    'user_id' => $owner->id,
                    'employee_code' => 'EMP-'.str_pad((string) $owner->id, 4, '0', STR_PAD_LEFT),
                    'full_name' => $owner->name,
                    'employment_status' => 'active',
                    'employment_type' => 'permanent',
                    'join_date' => now()->toDateString(),
                    'job_title' => 'Tenant Owner',
                ]);
            }
        }
    }
}
