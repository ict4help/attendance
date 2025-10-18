<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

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
        if (Schema::hasTable('settings')) {
            $appStatus = Setting::first()->appstatus ?? 'Disabled';
        } else {
            $appStatus = 'Disabled'; // fallback value if migrating
        }

        View::share('appMaintenanceStatus', $appStatus);
    }
}
