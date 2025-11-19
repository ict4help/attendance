<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\LanguagesController;
use App\Http\Controllers\DashboardsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\HolidaysController;
use App\Http\Controllers\LeavesController;
use App\Http\Controllers\LeaveTypesController;
use App\Http\Controllers\AttendancesController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SettingsController;
use App\Models\Leave;

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::post('/language-switch', [LanguagesController::class, 'languageSwitch'])->name('language.switch');
Route::get('/uploadIcon/{file}', 'App\Http\Controllers\FilesController@getIconDashboard')->name('uploadIcon.getIconDashboard');

/*Route::get('dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');*/

Route::get('welcome', function () {
    return view('welcome');
})->middleware(['auth', 'verified'])->name('welcome');

Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardsController::class, 'index'])->name('dashboard');

    Route::get('/documentation', function () { return view('documentation');});

    Route::post('/admin/maintenance-toggle', [SettingsController::class, 'toggleMaintenance'])->name('admin.maintenance.toggle');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/language-switch', [LanguagesController::class, 'languageSwitch'])->name('language.switch');

    //Dashboard
    Route::resource('dashboard', 'App\Http\Controllers\DashboardsController');
    Route::get('/calendar-events', [DashboardsController::class, 'getCalendarEvents'])->name('calendar.events');

    //Users
    Route::resource('user', 'App\Http\Controllers\UsersController');
    Route::post('user_mass_destroy', [UsersController::class, 'massDestroy'])->name('user.mass_destroy');

    //Department
    Route::resource('department', 'App\Http\Controllers\DepartmentsController');
    Route::post('department_mass_destroy', [DepartmentsController::class, 'massDestroy'])->name('department.mass_destroy');

    //Holidays
    Route::resource('holiday', 'App\Http\Controllers\HolidaysController');
    Route::post('holiday_mass_destroy', [HolidaysController::class, 'massDestroy'])->name('holiday.mass_destroy');
    Route::get('/holidayall', [HolidaysController::class, 'showAll'])->name('holiday.showAll');

    //Leave
    Route::resource('leave', 'App\Http\Controllers\LeavesController');
    Route::post('leave_mass_destroy', [LeavesController::class, 'massDestroy'])->name('leave.mass_destroy');
    Route::get('/leaveall', [LeavesController::class, 'leaveAll'])->name('leave.leaveAll');
    Route::get('/leaverequest', [LeavesController::class, 'leaveRequest'])->name('leave.leaveRequest');
    Route::post('/leaverequestapproval{id}', [LeavesController::class, 'leaveRequestApproval'])->name('leave.leaveRequestApproval');
    Route::get('/requestShowAll', [LeavesController::class, 'requestShowAll'])->name('leave.requestShowAll');

    //LeaveType
    Route::resource('leavetype', 'App\Http\Controllers\LeaveTypesController');
    Route::post('leavetype_mass_destroy', [LeaveTypesController::class, 'massDestroy'])->name('leavetype.mass_destroy');

    //Attendance
    Route::resource('attendance-main', 'App\Http\Controllers\AttendancesController');
    Route::post('attendance_mass_destroy', [AttendancesController::class, 'massDestroy'])->name('attendance.mass_destroy');

    //Settings
    Route::resource('setting', 'App\Http\Controllers\SettingsController');
    Route::post('setting_mass_destroy', [SettingsController::class, 'massDestroy'])->name('setting.mass_destroy');
    Route::get('/license-check', [App\Http\Controllers\SettingsController::class, 'licenseCheck'])->name('license.check'); // For some reason license/check is not working
    Route::post('/update/import', [App\Http\Controllers\SettingsController::class, 'importUpdate'])->name('update.import');
    Route::get('/update/logs', [App\Http\Controllers\SettingsController::class, 'showUpdateLogs'])->name('update.logs');
    Route::post('/run-update-cleanup', [\App\Http\Controllers\SettingsController::class, 'runCleanup'])->name('update.cleanup');
    Route::get('/update/download', [\App\Http\Controllers\SettingsController::class, 'downloadZip'])->name('update.download');

    //Artisan Commands
    Route::resource('command', 'App\Http\Controllers\CommandsController');
    Route::post('cacheclear', function () {
        if (Auth::user()->roleid == 'Admin' || Auth::user()->roleid == 'HR') {
            Artisan::call('cache:clear');
            return redirect()->back()->with('success','Completed with success!');
        }else{
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }
    })->middleware(['auth', 'verified'])->name('cacheclear');
    Route::post('configclear', function () {
        if (Auth::user()->roleid == 'Admin' || Auth::user()->roleid == 'HR') {
            Artisan::call('config:clear');
            return redirect()->back()->with('success','Completed with success!');
        }else{
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }
    })->middleware(['auth', 'verified'])->name('configclear');
    Route::post('viewclear', function () {
        if (Auth::user()->roleid == 'Admin' || Auth::user()->roleid == 'HR') {
            Artisan::call('view:clear');
            return redirect()->back()->with('success','Completed with success!');
        }else{
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }
    })->middleware(['auth', 'verified'])->name('viewclear');
    Route::post('composer-dump-autoload', function () {
        if (Auth::user()->roleid == 'Admin' || Auth::user()->roleid == 'HR') {
            /*system('composer dump-autoload');
            exec('composer dump-autoload');
            passthru('composer dump-autoload');*/
            // shell_exec('php artisan dump-autoload');
            shell_exec('composer dump-autoload');
            Artisan::call('optimize:clear');
            return redirect()->back()->with('success','Completed with success!');
        }else{
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }
    })->middleware(['auth', 'verified'])->name('composer-dump-autoload');
    Route::post('routeclear', function () {
        if (Auth::user()->roleid == 'Admin' || Auth::user()->roleid == 'HR') {
            Artisan::call('route:clear');
            return redirect()->back()->with('success','Completed with success!');
        }else{
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }
    })->middleware(['auth', 'verified'])->name('routeclear');
    Route::post('keygenerate', function () {
        if (Auth::user()->roleid == 'Admin' || Auth::user()->roleid == 'HR') {
            Artisan::call('key:generate');
            Auth::guard('web')->logout();
            //return view('auth.login')->with('success','Completed with success!');
            return redirect('/');
            //return redirect()->back()->with('success','Completed with success!');
        }else{
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }
    })->middleware(['auth', 'verified'])->name('keygenerate');

    Route::post('runallcommands', function () {
        if (Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR') {
            $laravelLogs = storage_path('logs/laravel.log');
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            shell_exec('composer dump-autoload');
            Artisan::call('optimize:clear');
            // Delete laravel.log if exists
            if (File::exists($laravelLogs)) {
                File::delete($laravelLogs);
                // \Log::info('Deleted laravel.log');
            }
            return redirect()->back()->with('success','Completed with success!');
        }else{
            return redirect()->back()->with('error','This command is prohibited! Only SuperAdmin is allowed!');
        }
    })->middleware(['auth', 'verified'])->name('runallcommands');

});

require __DIR__.'/auth.php';
