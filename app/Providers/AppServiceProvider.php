<?php

namespace App\Providers;

use App\Services\UfService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(UfService $service): void
    {
        View::share('valorUf', $service->getUf());
    }
}
