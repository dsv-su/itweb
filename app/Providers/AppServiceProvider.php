<?php

namespace App\Providers;

use App\Statamic\WarmableUrls;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Statamic\StaticCaching\WarmableUrls as StatamicWarmableUrls;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(StatamicWarmableUrls::class, WarmableUrls::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(Router $router): void
    {
        \Illuminate\Support\Facades\Bus::pipeThrough([\App\Bus\Middleware\SkipEndedProposalJobs::class]);

        // Run AFTER Statamic's CP StartSession middleware so $request->session() is available.
        $router->pushMiddlewareToGroup('statamic.cp', \App\Http\Middleware\ForceStatamicElevatedSession::class);
    }
}
