<?php

namespace App\Providers;

use App\CustomInertiaGateway;
use Illuminate\Support\ServiceProvider;
use Inertia\Ssr\Gateway;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (! env('APP_SSR_USE_NODE')) {
            $this->app->bind(Gateway::class, CustomInertiaGateway::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
