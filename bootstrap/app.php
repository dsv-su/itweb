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
        // Redirect even stale form submissions before CSRF, authentication and model binding.
        $middleware->prependToPriorityList(
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \App\Http\Middleware\EnsureTravelEnabled::class,
        );
        $middleware->web(append: [
            \App\Http\Middleware\CheckLocalization::class,
            \App\Http\Middleware\SyncDaisyUnitOnLogin::class,
        ]);
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
            'dsv' => \App\Http\Middleware\DSVStaffEntitlement::class,
            'review' => \App\Http\Middleware\EnsureUserForReview::class,
            'show' => \App\Http\Middleware\EnsureUserForShow::class,
            'view' => \App\Http\Middleware\EnsureUserForView::class,
            'edit' => \App\Http\Middleware\EnsureUserForEdit::class,
            'fo' => \App\Http\Middleware\EnsureUserIsFO::class,
            'helpdesk' => \App\Http\Middleware\EnsureUserIsHelpDesk::class,
            'checklang' => \App\Http\Middleware\CheckLocalization::class,
            'locale' => \App\Http\Middleware\Switchlocale::class,
            'download' => \App\Http\Middleware\EnsureUserForDownload::class,
            'vicehead' => \App\Http\Middleware\EnsureUserIsVice::class,
            'statamic.elevate_off' => \App\Http\Middleware\ForceStatamicElevatedSession::class,
            'pp.title' => \App\Http\Middleware\SetProjectProposalsTitle::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
