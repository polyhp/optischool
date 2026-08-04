<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'menu.access' => \App\Http\Middleware\CheckMenuAccess::class,
            'subscription' => \App\Http\Middleware\CheckSubscription::class,
            'onboarding.complete' => \App\Http\Middleware\EnsureOnboardingComplete::class,
            'active.year.write' => \App\Http\Middleware\EnsureActiveYearForMutations::class,
            'super-admin' => \App\Http\Middleware\CheckSuperAdmin::class,
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\LoadActiveYear::class,
            \App\Http\Middleware\PreventBackHistory::class,
            \App\Http\Middleware\CaptureReferral::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'subscribe/webhook',
            'invite/accept/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
