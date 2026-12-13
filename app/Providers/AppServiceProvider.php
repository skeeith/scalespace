<?php

namespace App\Providers;

use Illuminate\Foundation\Http\FormRequest;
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
    public function boot(): void
    {
        FormRequest::failOnUnknownFields();

        \App\Models\Branch::observe(\App\Observers\BranchObserver::class);
        \App\Models\CostCenter::observe(\App\Observers\CostCenterObserver::class);
        \App\Models\Module::observe(\App\Observers\ModuleObserver::class);
        \App\Models\User::observe(\App\Observers\UserObserver::class);
        \App\Models\Warehouse::observe(\App\Observers\WarehouseObserver::class);
    }
}
