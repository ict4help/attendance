<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Blade;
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

        if (!file_exists(storage_path('installed.lock'))) {
            config(['session.driver' => 'file']); //By default the session is saved on DB, but since the DB has no sessions table created yes, we push the session to be save on file only on install process, then will switch back to DB by itself.
        }

        if ($isInstalled && Schema::hasTable('settings')) {
            $appSetting = Setting::first();
            $appStatus = $appSetting->appstatus ?? 'Disabled';
            $appName = $appSetting->appname ?? 'Attendance Management System';
            $imgHeight = $appSetting->imgheight;
            $imgWidth = $appSetting->imgwidth;
            $leavePending = Leave::where('leavestatus', 'Pending')->count();
        } else {
            $appSetting = null; // ✅ initialize to avoid undefined variable
            $appStatus = 'Disabled'; // fallback value if migrating
            $appName = 'Attendance Management System';
            $imgHeight = '50';
            $imgWidth = '180';
            $leavePending = '0';
        }

        View::share('appSetting', $appSetting);
        View::share('appMaintenanceStatus', $appStatus);
        View::share('appName', $appName);
        View::share('imgHeight', $imgHeight);
        View::share('imgWidth', $imgWidth);
        View::share('leavePending', $leavePending);

        Blade::directive('money', function ($expression) {
            return "<?php echo \\App\\Helpers\\FormatHelper::money($expression); ?>";
        });
    }
}
