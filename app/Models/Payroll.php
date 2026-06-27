<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    //
    protected $table = 'payrolls';

    protected $fillable = [
        'emp_code',
        'year',
        'month',
        'workeddays',
        'basesalary',        
        'workedhours',
        'salworkedhours',
        'salworkedhoursawarded',
        'bonusfidelity',
        'bonustransport',
        'overtimehours',
        'overtimepay',
        'benefittotal',
        'vacationdays',
        'vacationpay',
        'paidleavedays',
        'unpaidleavedays',
        'salgross',
        'totalgross',
        'mealticket',
        'giftticket',
        'cas',
        'cass',
        'tax',
        'netincome',
        'underxyear',
        'personcare',
        'childstudy',
        'taxableincome',
        'netsalary',
        'advancesalary',
        'remainsalary',
        'created_by',
        'updated_by',
    ];

    public static function boot()
    {
        parent::boot();

        Payroll::observe(new \App\Observers\UserActionsObserver);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'emp_code', 'usercode');
    }
}
