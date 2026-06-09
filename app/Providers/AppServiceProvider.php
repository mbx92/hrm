<?php

namespace App\Providers;

use App\Jobs\AccrueLeaveBalancesJob;
use App\Jobs\SendContractReminderJob;
use App\Jobs\SendInvoiceDueRemindersJob;
use App\Models\AuditLog;
use App\Support\Tenancy\CurrentTenant;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CurrentTenant::class, fn () => new CurrentTenant);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureAuditListeners();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : Password::min(8),
        );
    }

    protected function configureAuditListeners(): void
    {
        Event::listen(Login::class, fn (Login $event) => $this->writeAuthAuditLog(
            userId: $event->user->id,
            tenantId: $event->user->tenant_id,
            action: 'auth.login',
            metadata: ['remember' => $event->remember],
        ));

        Event::listen(Logout::class, fn (Logout $event) => $this->writeAuthAuditLog(
            userId: $event->user?->id,
            tenantId: $event->user?->tenant_id,
            action: 'auth.logout',
        ));

        Event::listen(Verified::class, fn (Verified $event) => $this->writeAuthAuditLog(
            userId: $event->user->id,
            tenantId: $event->user->tenant_id,
            action: 'auth.email_verified',
        ));

        Event::listen(PasswordReset::class, fn (PasswordReset $event) => $this->writeAuthAuditLog(
            userId: $event->user->id,
            tenantId: $event->user->tenant_id,
            action: 'auth.password_reset',
        ));
    }

    protected function writeAuthAuditLog(?int $userId, ?int $tenantId, string $action, array $metadata = []): void
    {
        if (! $userId) {
            return;
        }

        AuditLog::query()->create([
            'actor_id' => $userId,
            'tenant_id' => $tenantId,
            'action' => $action,
            'target_type' => 'user',
            'target_id' => (string) $userId,
            'metadata' => $metadata,
            'acted_at' => now(),
        ]);
    }
}
