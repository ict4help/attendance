<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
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
Route::get('/documentation', function () { return view('documentation');});

/*Route::get('dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');*/

Route::get('welcome', function () {
    return view('welcome');
})->middleware(['auth', 'verified'])->name('welcome');

Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardsController::class, 'index'])->name('dashboard');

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
    Route::resource('attendance', 'App\Http\Controllers\AttendancesController');
    Route::post('attendance_mass_destroy', [AttendancesController::class, 'massDestroy'])->name('attendance.mass_destroy');
    Route::get('/attendanceall', [AttendancesController::class, 'showAll'])->name('attendance.showAll');

    Route::get('/api', function () {
        if (Auth::user()->roleid == "Admin" OR Auth::user()->roleid == "HR") {
            $events = Leave::orderBy('leavedatefromnr', 'desc')->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->where('leavestatus', __('general.Leave_Status_Approved'))->select('id', 'userid', 'leavetypeid', 'leavedatefrom as start', 'leavedateto as end')->get();
            foreach($events as $event) //keep event as variable otherwise will not work
            {
                $type = $event->leaveType['typename'];
                $event->title = $event->id . ' - ' .$type;
                //$event->title = $event->id . ' - ' .$event->leavetypeid;
                //$event->url = url('dashboard/' . $event->id);
                $event->url = url('leave/' . $event->id);
            }
            if ($events) {
                return $events;
            } else {}
            
        }else{
            $events = Leave::where('userid', Auth::user()->id)->orderBy('leavedatefromnr', 'desc')->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->where('leavestatus', __('general.Leave_Status_Approved'))->select('id', 'userid', 'leavetypeid', 'leavedatefrom as start', 'leavedateto as end')->get();
            foreach($events as $event) //keep event as variable otherwise will not work
            {
                $type = $event->leaveType['typename'];
                $event->title = 'ID-' . $event->id . ' - ' .$type;
                //$event->title = $event->id . ' - ' .$event->leavetypeid;
                //$event->url = url('dashboard/' . $event->id);
                $event->url = url('leave/' . $event->id);
            }
            if ($events) {
                return $events;
            } else {}
        }
    });

    //Reports
    Route::resource('report', 'App\Http\Controllers\ReportsController');
    Route::post('report_mass_destroy', [ReportsController::class, 'massDestroy'])->name('report.mass_destroy');

    //Settings
    Route::resource('setting', 'App\Http\Controllers\SettingsController');
    Route::post('setting_mass_destroy', [SettingsController::class, 'massDestroy'])->name('setting.mass_destroy');

});

require __DIR__.'/auth.php';
