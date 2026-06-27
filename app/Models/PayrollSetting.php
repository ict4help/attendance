<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class PayrollSetting extends Model
{
    //
    protected $table = 'payroll_settings';
    protected $fillable = ['setting_date', 'status', 'cas', 'cass', 'tax', 'base_salary', 'meal_ticket', 'salary_advance', 'gift_ticket', 'is_under_years', 'under_years_tax', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        PayrollSetting::observe(new \App\Observers\UserActionsObserver);
    }

    public static function boot()
    {
        parent::boot();

        PayrollSetting::observe(new \App\Observers\UserActionsObserver);
    }

    public function createdUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
