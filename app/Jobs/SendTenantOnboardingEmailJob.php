<?php

namespace App\Jobs;

use App\Mail\TenantPendingActivationMail;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendTenantOnboardingEmailJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $tenantId,
        public int $userId,
    ) {}

    public function handle(): void
    {
        $tenant = Tenant::query()->find($this->tenantId);
        $user = User::query()->find($this->userId);

        if (! $tenant || ! $user) {
            return;
        }

        Mail::to($user->email)->send(new TenantPendingActivationMail($tenant, $user));
    }
}
