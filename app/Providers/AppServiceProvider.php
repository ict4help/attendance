<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\File;
use App\Models\Setting;
use App\Models\Leave;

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
        $isInstalled = File::exists(storage_path('installed.lock'));
        // $settings = null;

        if (!file_exists(storage_path('installed.lock'))) {
            config(['session.driver' => 'file']); //By default the session is saved on DB, but since the DB has no sessions table created yes, we push the session to be save on file only on install process, then will switch back to DB by itself.
        }

        if ($isInstalled && Schema::hasTable('settings')) {
            $appStatus = Setting::first()->appstatus ?? 'Disabled';
            $leavePending = Leave::where('leavestatus', 'Pending')->count();
        } else {
            $appStatus = 'Disabled'; // fallback value if migrating
            $leavePending = '0';
        }

        View::share('appMaintenanceStatus', $appStatus);
        View::share('leavePending', $leavePending);
    }
}
