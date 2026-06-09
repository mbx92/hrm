<?php

use App\Jobs\AccrueLeaveBalancesJob;
use App\Jobs\SendContractReminderJob;
use App\Jobs\SendInvoiceDueRemindersJob;
use App\Http\Middleware\EnsureTenantAdmin;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\ResolveTenantContext;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            ResolveTenantContext::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'tenant.admin' => EnsureTenantAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->job(new SendInvoiceDueRemindersJob)->dailyAt('08:00');
        $schedule->job(new SendContractReminderJob)->dailyAt('09:00');
        $schedule->job(new AccrueLeaveBalancesJob)->monthlyOn(1, '01:00');
        $schedule->command('attendance:auto-mark-absent')->dailyAt('00:30');
    })
    ->create();
