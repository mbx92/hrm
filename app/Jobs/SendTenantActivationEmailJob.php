<?php

namespace App\Jobs;

use App\Mail\TenantActivatedMail;
use App\Models\Tenant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendTenantActivationEmailJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $tenantId,
    ) {}

    public function handle(): void
    {
        $tenant = Tenant::query()->with('users')->find($this->tenantId);

        if (! $tenant) {
            return;
        }

        $owner = $tenant->users()->orderBy('id')->first();

        if (! $owner) {
            return;
        }

        Mail::to($owner->email)->send(new TenantActivatedMail($tenant, $owner));
    }
}
