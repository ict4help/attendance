<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::post('/language-switch', [App\Http\Controllers\LanguagesController::class, 'languageSwitch'])->name('language.switch');
Route::get('/uploadIcon/{file}', 'App\Http\Controllers\FilesController@getIconDashboard')->name('uploadIcon.getIconDashboard');

/*Route::get('dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');*/

Route::get('welcome', function () {
    return view('welcome');
})->middleware(['auth', 'verified'])->name('welcome');

Route::middleware('auth')->group(function () {

    Route::get('/', [App\Http\Controllers\DashboardsController::class, 'index'])->name('dashboard');

    Route::get('/documentation', function () { return view('documentation');});

    Route::post('/admin/maintenance-toggle', [App\Http\Controllers\SettingsController::class, 'toggleMaintenance'])->name('admin.maintenance.toggle');

    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/language-switch', [App\Http\Controllers\LanguagesController::class, 'languageSwitch'])->name('language.switch');

    //Dashboard
    Route::resource('dashboard', 'App\Http\Controllers\DashboardsController');
    Route::get('/calendar-events', [App\Http\Controllers\DashboardsController::class, 'getCalendarEvents'])->name('calendar.events');

    //Users
    Route::resource('user', 'App\Http\Controllers\UsersController');
    Route::post('user_mass_destroy', [App\Http\Controllers\UsersController::class, 'massDestroy'])->name('user.mass_destroy');

    //UserAction
    Route::resource('useraction', 'App\Http\Controllers\UserActionsController');
    Route::post('useraction_mass_destroy', ['uses' => 'App\Http\Controllers\UserActionsController@massDestroy', 'as' => 'useraction.mass_destroy']);
    Route::get('useraction_deleteall', [App\Http\Controllers\UserActionsController::class, 'DeleteAll'])->name('useraction.DeleteAll');

    //Department
    Route::resource('department', 'App\Http\Controllers\DepartmentsController');
    Route::post('department_mass_destroy', [App\Http\Controllers\DepartmentsController::class, 'massDestroy'])->name('department.mass_destroy');

    //Holidays
    Route::resource('holiday', 'App\Http\Controllers\HolidaysController');
    Route::post('holiday_mass_destroy', [App\Http\Controllers\HolidaysController::class, 'massDestroy'])->name('holiday.mass_destroy');
    Route::get('/holidayall', [App\Http\Controllers\HolidaysController::class, 'showAll'])->name('holiday.showAll');

    //Leave
    Route::resource('leave', 'App\Http\Controllers\LeavesController');
    Route::post('leave_mass_destroy', [App\Http\Controllers\LeavesController::class, 'massDestroy'])->name('leave.mass_destroy');
    Route::get('/leaveall', [App\Http\Controllers\LeavesController::class, 'leaveAll'])->name('leave.leaveAll');
    Route::get('/leaverequest', [App\Http\Controllers\LeavesController::class, 'leaveRequest'])->name('leave.leaveRequest');
    Route::post('/leaverequestapproval{id}', [App\Http\Controllers\LeavesController::class, 'leaveRequestApproval'])->name('leave.leaveRequestApproval');
    Route::get('/requestShowAll', [App\Http\Controllers\LeavesController::class, 'requestShowAll'])->name('leave.requestShowAll');

    //LeaveType
    Route::resource('leavetype', 'App\Http\Controllers\LeaveTypesController');
    Route::post('leavetype_mass_destroy', [App\Http\Controllers\LeaveTypesController::class, 'massDestroy'])->name('leavetype.mass_destroy');

    //Attendance
    Route::resource('attendance-main', 'App\Http\Controllers\AttendancesController');
    Route::post('attendance_mass_destroy', [App\Http\Controllers\AttendancesController::class, 'massDestroy'])->name('attendance.mass_destroy');

    //Settings
    Route::resource('setting', 'App\Http\Controllers\SettingsController');
    Route::post('setting_mass_destroy', [App\Http\Controllers\SettingsController::class, 'massDestroy'])->name('setting.mass_destroy');
    Route::get('/license-check', [App\Http\Controllers\SettingsController::class, 'licenseCheck'])->name('license.check'); // For some reason license/check is not working
    Route::post('/update/import', [App\Http\Controllers\SettingsController::class, 'importUpdate'])->name('update.import');
    Route::get('/update/logs', [App\Http\Controllers\SettingsController::class, 'showUpdateLogs'])->name('update.logs');
    Route::post('/run-update-cleanup', [App\Http\Controllers\SettingsController::class, 'runCleanup'])->name('update.cleanup');
    Route::get('/update/download', [App\Http\Controllers\SettingsController::class, 'downloadZip'])->name('update.download');

    //Contract
    Route::resource('contract', 'App\Http\Controllers\ContractsController');
    Route::post('contract_mass_destroy', [\App\Http\Controllers\ContractsController::class, 'massDestroy'])->name('contract.mass_destroy');

    //ContractAnnex
    Route::resource('contractannex', 'App\Http\Controllers\ContractAnnexesController');
    Route::post('contractannex_mass_destroy', [\App\Http\Controllers\ContractAnnexesController::class, 'massDestroy'])->name('contractannex.mass_destroy');

    //Payroll
    Route::resource('payroll', 'App\Http\Controllers\PayrollsController');
    Route::post('payroll_mass_destroy', [App\Http\Controllers\PayrollsController::class, 'massDestroy'])->name('payroll.mass_destroy');
    Route::post('/payroll/generate', [App\Http\Controllers\PayrollsController::class, 'generate'])->name('payroll.generate');
    Route::get('/payroll/{id}/payslip', [App\Http\Controllers\PayrollsController::class, 'payslip'])->name('payroll.payslip');

    //PayrollSetting
    Route::resource('payrollsetting', 'App\Http\Controllers\PayrollSettingsController');
    Route::post('payrollsetting_mass_destroy', [App\Http\Controllers\PayrollSettingsController::class, 'massDestroy'])->name('payrollsetting.mass_destroy');
    Route::get('/payrollsetting/{id}/clone', [App\Http\Controllers\PayrollSettingsController::class, 'clonePayrollSetting'])->name('payrollsetting.clonePayrollSetting');

    //Company
    Route::resource('company', 'App\Http\Controllers\CompaniesController');
    Route::post('company_mass_destroy', [App\Http\Controllers\CompaniesController::class, 'massDestroy'])->name('company.mass_destroy');

    //Country
    Route::resource('country', 'App\Http\Controllers\CountriesController');
    Route::post('country_mass_destroy', [App\Http\Controllers\CountriesController::class, 'massDestroy'])->name('country.mass_destroy');

    //Currency
    Route::resource('currency', 'App\Http\Controllers\CurrenciesController');
    Route::post('currency_mass_destroy', [App\Http\Controllers\CurrenciesController::class, 'massDestroy'])->name('currency.mass_destroy');

    //HR Dashboard
    Route::get('/hr/dashboard', [App\Http\Controllers\HrDashboardsController::class, 'index'])->name('hr.dashboard');

    //Expense
    Route::resource('expense', 'App\Http\Controllers\ExpensesController');
    Route::post('expense_mass_destroy', [App\Http\Controllers\ExpensesController::class, 'massDestroy'])->name('expense.mass_destroy');

    //ExpenseType
    Route::resource('expensetype', 'App\Http\Controllers\ExpenseTypesController');
    Route::post('expensetype_mass_destroy', [App\Http\Controllers\ExpenseTypesController::class, 'massDestroy'])->name('expensetype.mass_destroy');

    //Benefit
    Route::resource('benefit', 'App\Http\Controllers\BenefitsController');
    Route::post('benefit_mass_destroy', [App\Http\Controllers\BenefitsController::class, 'massDestroy'])->name('benefit.mass_destroy');

    //Deduction
    Route::resource('deduction', 'App\Http\Controllers\DeductionsController');
    Route::post('deduction_mass_destroy', [App\Http\Controllers\DeductionsController::class, 'massDestroy'])->name('deduction.mass_destroy');

    //DeductionPersonCare
    Route::resource('deductionpersoncare', 'App\Http\Controllers\DeductionPersonCaresController');
    Route::post('deductionpersoncare_mass_destroy', [App\Http\Controllers\DeductionPersonCaresController::class, 'massDestroy'])->name('deductionpersoncare.mass_destroy');

    //Overtime
    Route::resource('overtime', 'App\Http\Controllers\OvertimesController');
    Route::post('overtime_mass_destroy', [App\Http\Controllers\OvertimesController::class, 'massDestroy'])->name('overtime.mass_destroy');

    //OvertimeType
    Route::resource('overtimetype', 'App\Http\Controllers\OvertimeTypesController');
    Route::post('overtimetype_mass_destroy', [App\Http\Controllers\OvertimeTypesController::class, 'massDestroy'])->name('overtimetype.mass_destroy');

    //Vacation
    Route::resource('vacation', 'App\Http\Controllers\VacationsController');
    Route::post('vacation_mass_destroy', [App\Http\Controllers\VacationsController::class, 'massDestroy'])->name('vacation.mass_destroy');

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
